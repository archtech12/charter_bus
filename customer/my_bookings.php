<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['customer']);

$customer_id = $_SESSION['user_id'];

$query = "SELECT b.*, bus.bus_number, bus.capacity 
          FROM bookings b 
          JOIN buses bus ON b.bus_id = bus.id 
          WHERE b.customer_id = ? 
          ORDER BY b.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

include '../includes/header.php';
?>

<div class="row mb-4 align-items-end">
    <div class="col-md-6 text-center text-md-start">
        <h2 class="fw-bold">My Bookings</h2>
        <p class="text-secondary">View and manage your charter bus requests.</p>
    </div>
    <div class="col-md-6 text-center text-md-end">
        <a href="dashboard.php" class="btn btn-outline-primary"><i class="fas fa-plus me-2"></i>New Booking</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <?php if (!empty($bookings)): ?>
            <div class="table-responsive bg-white rounded shadow-sm">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 px-4">Trip Details</th>
                            <th class="py-3">Bus No.</th>
                            <th class="py-3">Date & Time</th>
                            <th class="py-3">Cost</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 px-4 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td class="px-4">
                                    <div class="fw-bold"><?php echo $booking['pickup_location']; ?></div>
                                    <div class="small text-muted text-uppercase">To: <?php echo $booking['destination']; ?></div>
                                </td>
                                <td><?php echo $booking['bus_number']; ?> <small class="text-muted">(<?php echo $booking['passenger_count']; ?> pax)</small></td>
                                <td>
                                    <div><?php echo date('M d, Y', strtotime($booking['trip_date'])); ?></div>
                                    <div class="small text-muted"><?php echo date('h:i A', strtotime($booking['trip_time'])); ?> (<?php echo $booking['duration_hours']; ?> hrs)</div>
                                </td>
                                <td><span class="fw-bold text-dark"><?php echo format_currency($booking['total_price']); ?></span></td>
                                <td><?php echo get_status_badge($booking['status']); ?></td>
                                <td class="px-4 text-end">
                                    <?php if ($booking['status'] == 'pending'): ?>
                                        <a href="cancel_booking.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to cancel this booking request?')">Cancel</a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light border px-3" disabled>Locked</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="bg-light p-5 rounded-4 text-center">
                <i class="far fa-calendar-times fa-3x text-muted mb-3"></i>
                <h4>No bookings found</h4>
                <p class="text-secondary">You haven't made any booking requests yet.</p>
                <a href="dashboard.php" class="btn btn-primary px-4 mt-2">Start Booking</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
