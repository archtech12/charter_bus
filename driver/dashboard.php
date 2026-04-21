<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['driver']);

// Find the internal driver ID for this user
$user_id = $_SESSION['user_id'];
$res_d = $conn->query("SELECT id FROM drivers WHERE user_id = $user_id");
$driver = $res_d->fetch_assoc();
$driver_id = $driver['id'] ?? 0;

// Fetch assigned trips
$query = "SELECT b.*, u.name as customer, bus.bus_number, u.phone as customer_phone 
          FROM bookings b 
          JOIN users u ON b.customer_id = u.id 
          JOIN buses bus ON b.bus_id = bus.id 
          WHERE b.driver_id = ? AND b.status IN ('approved', 'ongoing', 'completed')
          ORDER BY b.trip_date DESC, b.trip_time DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$trips = $stmt->get_result();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">My Trips</h2>
        <p class="text-secondary">View and manage your assigned charter trips.</p>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <?php if ($trips->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($trip = $trips->fetch_assoc()): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Trip #BK-0<?php echo $trip['id']; ?></span>
                                <?php echo get_status_badge($trip['status']); ?>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="text-muted small text-uppercase">Date & Time</label>
                                        <div class="fw-bold"><?php echo date('D, d M Y', strtotime($trip['trip_date'])); ?></div>
                                        <div class="fw-bold text-primary"><?php echo date('h:i A', strtotime($trip['trip_time'])); ?></div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-muted small text-uppercase">Bus Number</label>
                                        <div class="fw-bold"><?php echo $trip['bus_number']; ?></div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="text-muted small text-uppercase">Route</label>
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-map-marker-alt text-success mt-1 me-2"></i>
                                        <div>
                                            <div class="fw-bold"><?php echo $trip['pickup_location']; ?></div>
                                            <div class="text-muted small">to</div>
                                            <div class="fw-bold"><?php echo $trip['destination']; ?></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-3 bg-light rounded mb-3">
                                    <label class="text-muted small text-uppercase mb-1 d-block">Customer Details</label>
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-bold"><?php echo $trip['customer']; ?></span>
                                        <a href="tel:<?php echo $trip['customer_phone']; ?>" class="text-primary text-decoration-none small">
                                            <i class="fas fa-phone-alt me-1"></i> <?php echo $trip['customer_phone']; ?>
                                        </a>
                                    </div>
                                    <?php if($trip['special_requests']): ?>
                                        <div class="mt-2 text-danger small">
                                            <strong>Note:</strong> <?php echo $trip['special_requests']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="d-grid gap-2">
                                    <?php if($trip['status'] == 'approved'): ?>
                                        <a href="update_trip.php?id=<?php echo $trip['id']; ?>&status=ongoing" class="btn btn-primary" onclick="return confirm('Start this trip?')">Start Trip</a>
                                    <?php elseif($trip['status'] == 'ongoing'): ?>
                                        <a href="update_trip.php?id=<?php echo $trip['id']; ?>&status=completed" class="btn btn-success" onclick="return confirm('Mark this trip as completed?')">Complete Trip</a>
                                    <?php else: ?>
                                        <button class="btn btn-light border" disabled>Trip Finished</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="bg-light p-5 rounded-4 text-center">
                <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                <h4>No trips assigned</h4>
                <p class="text-secondary">You don't have any assigned or active trips at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
