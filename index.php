<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Fetch available buses for display
$query = "SELECT * FROM buses WHERE status = 'available' LIMIT 3";
$result = $conn->query($query);
$featured_buses = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $featured_buses[] = $row;
    }
}

include 'includes/header.php';
?>

<div class="row align-items-center py-5">
    <div class="col-lg-6">
        <h1 class="display-4 fw-bold text-primary mb-4">Reliable Charter Bus Services for Every Journey</h1>
        <p class="lead mb-4 text-secondary">Book high-quality, comfortable buses for your school trips, corporate events, and group travel needs. Professional drivers and premium amenities guaranteed.</p>
        <div class="d-grid d-md-flex gap-3">
            <a href="register.php" class="btn btn-primary btn-lg px-4 py-3">Get Started Today</a>
            <a href="#featured" class="btn btn-outline-primary btn-lg px-4 py-3">View Our Fleet</a>
        </div>
    </div>
    <div class="col-lg-6 mt-5 mt-lg-0">
        <div class="p-4 bg-light rounded-4 shadow-sm border">
            <h3 class="mb-4">Quick Booking Inquiry</h3>
            <form action="register.php" method="GET">
                <div class="mb-3">
                    <label class="form-label">Pickup Location</label>
                    <input type="text" class="form-control" placeholder="Where should we pick you up?">
                </div>
                <div class="mb-3">
                    <label class="form-label">Destination</label>
                    <input type="text" class="form-control" placeholder="Where are you headed?">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Travel Date</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pax Count</label>
                        <input type="number" class="form-control" placeholder="50">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 mt-2">Check Availability</button>
            </form>
        </div>
    </div>
</div>

<section id="featured" class="py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Premium Fleet</h2>
        <p class="text-secondary">Choose the perfect bus for your group size and requirements</p>
    </div>
    
    <div class="row">
        <?php if (!empty($featured_buses)): ?>
            <?php foreach ($featured_buses as $bus): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <div class="position-relative">
                            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $bus['photo'] ?: 'bus-placeholder.jpg'; ?>" class="card-img-top" alt="Bus <?php echo $bus['bus_number']; ?>" style="height: 200px; object-fit: cover; background-color: #eee;">
                            <span class="position-absolute top-0 end-0 m-3 badge bg-primary"><?php echo $bus['capacity']; ?> Seats</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-primary"><?php echo $bus['bus_number']; ?></h5>
                            <p class="card-text text-secondary mb-3">
                                <i class="fas fa-star text-warning me-1"></i>
                                <?php echo $bus['amenities']; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0 fw-bold"><?php echo format_currency($bus['hourly_rate']); ?><small class="text-muted fw-normal">/hr</small></span>
                                <a href="register.php" class="btn btn-sm btn-outline-primary px-3">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted">
                <p>No available buses at the moment. Please check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="py-5 bg-light rounded-4">
    <div class="container overflow-hidden">
        <div class="row gx-5">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="text-center p-3">
                    <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-shield-alt fa-2x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Safe & Secure</h4>
                    <p class="text-secondary">Regularly maintained fleet and vetted professional drivers for your peace of mind.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="text-center p-3">
                    <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-clock fa-2x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Always On Time</h4>
                    <p class="text-secondary">Punctuality is our core value. We ensure your group stays on schedule throughout the trip.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-3">
                    <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-4" style="width: 80px; height: 80px;">
                        <i class="fas fa-hand-holding-usd fa-2x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Competitive Rates</h4>
                    <p class="text-secondary">Premium transportation service at prices that provide maximum value for your organization.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
