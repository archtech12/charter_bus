<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['customer']);

if (!isset($_GET['bus_id'])) {
    header("Location: dashboard.php");
    exit();
}

$bus_id = (int)$_GET['bus_id'];
$stmt = $conn->prepare("SELECT * FROM buses WHERE id = ? AND status = 'available'");
$stmt->bind_param("i", $bus_id);
$stmt->execute();
$bus = $stmt->get_result()->fetch_assoc();

if (!$bus) {
    header("Location: dashboard.php?error=bus_not_found");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pickup = sanitize($_POST['pickup_location']);
    $destination = sanitize($_POST['destination']);
    $trip_date = $_POST['trip_date'];
    $trip_time = $_POST['trip_time'];
    $duration = (int)$_POST['duration_hours'];
    $passengers = (int)$_POST['passenger_count'];
    $requests = sanitize($_POST['special_requests']);
    
    // Simple validation
    if (empty($pickup) || empty($destination) || empty($trip_date) || empty($trip_time) || $duration <= 0 || $passengers <= 0) {
        $error = "Please fill in all required fields correctly.";
    } elseif ($passengers > $bus['capacity']) {
        $error = "Passenger count exceeds bus capacity (" . $bus['capacity'] . ").";
    } else {
        $total_price = $duration * $bus['hourly_rate'];
        $customer_id = $_SESSION['user_id'];
        $status = 'pending';

        $stmt_book = $conn->prepare("INSERT INTO bookings (customer_id, bus_id, pickup_location, destination, trip_date, trip_time, duration_hours, passenger_count, special_requests, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt_book->bind_param("iissssiisds", $customer_id, $bus_id, $pickup, $destination, $trip_date, $trip_time, $duration, $passengers, $requests, $total_price, $status);
        
        if ($stmt_book->execute()) {
            $success = "Booking request submitted successfully! Redirecting to your bookings...";
            header("refresh:2;url=my_bookings.php");
        } else {
            $error = "Failed to submit booking. Please try again.";
        }
        $stmt_book->close();
    }
}

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-4 bg-primary text-white p-4 d-flex flex-column justify-content-center text-center">
                    <i class="fas fa-bus fa-4x mb-4"></i>
                    <h3>Bus Details</h3>
                    <p class="mb-1"><strong>No:</strong> <?php echo $bus['bus_number']; ?></p>
                    <p class="mb-1"><strong>Cap:</strong> <?php echo $bus['capacity']; ?> Seats</p>
                    <p class="mb-4"><strong>Rate:</strong> <?php echo format_currency($bus['hourly_rate']); ?>/hr</p>
                    <div class="bg-white text-primary p-3 rounded small">
                        <strong>Amenities:</strong><br>
                        <?php echo $bus['amenities']; ?>
                    </div>
                </div>
                <div class="col-md-8 p-4">
                    <h2 class="fw-bold mb-4">Booking Request</h2>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form action="book_bus.php?bus_id=<?php echo $bus_id; ?>" method="POST" id="bookingForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Pickup Location *</label>
                                <input type="text" name="pickup_location" class="form-control" placeholder="e.g. Kano Central Station" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Destination *</label>
                                <input type="text" name="destination" class="form-control" placeholder="e.g. Abuja Gwagwalada" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Trip Date *</label>
                                <input type="date" name="trip_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Trip Time *</label>
                                <input type="time" name="trip_time" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Duration (Hours) *</label>
                                <input type="number" name="duration_hours" id="duration" class="form-control" min="1" max="240" value="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Pax Count *</label>
                                <input type="number" name="passenger_count" class="form-control" min="1" max="<?php echo $bus['capacity']; ?>" placeholder="Max: <?php echo $bus['capacity']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Special Requests</label>
                            <textarea name="special_requests" class="form-control" rows="2" placeholder="Any special needs? (e.g. ramp access, extra luggage)"></textarea>
                        </div>

                        <div class="alert alert-info py-2 d-flex justify-content-between align-items-center">
                            <span>Estimated Total:</span>
                            <strong id="totalPrice"><?php echo format_currency($bus['hourly_rate']); ?></strong>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const hourlyRate = <?php echo $bus['hourly_rate']; ?>;
    const durationInput = document.getElementById('duration');
    const displayTotal = document.getElementById('totalPrice');

    durationInput.addEventListener('input', function() {
        const duration = parseInt(this.value) || 1;
        const total = duration * hourlyRate;
        displayTotal.innerText = '₦' + total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    });
</script>

<?php include '../includes/footer.php'; ?>
