<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['customer']);

// Fetch all available buses
$query = "SELECT * FROM buses WHERE status = 'available'";
$result = $conn->query($query);
$buses = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $buses[] = $row;
    }
}

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">Available Buses</h2>
        <p class="text-secondary">Select a bus to begin your booking request.</p>
    </div>
</div>

<div class="row">
    <?php if (!empty($buses)): ?>
        <?php foreach ($buses as $bus): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $bus['photo'] ?: 'bus-placeholder.jpg'; ?>" class="card-img-top" alt="Bus" style="height: 200px; object-fit: cover; background-color: #eee;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title fw-bold text-primary mb-0"><?php echo $bus['bus_number']; ?></h5>
                            <span class="badge bg-light text-primary border"><?php echo $bus['capacity']; ?> Pax</span>
                        </div>
                        <p class="card-text small text-secondary mb-3">
                            <strong>Amenities:</strong> <?php echo $bus['amenities']; ?>
                        </p>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 mb-0 fw-bold"><?php echo format_currency($bus['hourly_rate']); ?><small class="text-muted fw-normal">/hr</small></span>
                            <a href="book_bus.php?bus_id=<?php echo $bus['id']; ?>" class="btn btn-primary px-4">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <div class="bg-light p-5 rounded-4">
                <i class="fas fa-bus fa-3x text-muted mb-3"></i>
                <h4>No buses available right now</h4>
                <p class="text-secondary">Please check back later or contact us for special inquiries.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
