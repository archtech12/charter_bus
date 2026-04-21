<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['admin']);

// Stats fetching
$stats = [];

// Pending bookings
$res = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
$stats['pending'] = $res->fetch_assoc()['total'];

// Approved/Today's Trips
$today = date('Y-m-d');
$res = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'approved' AND trip_date = '$today'");
$stats['today'] = $res->fetch_assoc()['total'];

// This Month's Revenue
$month = date('Y-m');
$res = $conn->query("SELECT SUM(total_price) as total FROM bookings WHERE (status = 'approved' OR status = 'completed') AND trip_date LIKE '$month%'");
$stats['revenue'] = $res->fetch_assoc()['total'] ?? 0;

// Recent Bookings
$recent_bookings = [];
$res = $conn->query("SELECT b.*, u.name as customer_name FROM bookings b JOIN users u ON b.customer_id = u.id ORDER BY b.created_at DESC LIMIT 5");
while ($row = $res->fetch_assoc()) {
    $recent_bookings[] = $row;
}

include '../includes/header.php';
?>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 bg-warning bg-opacity-10">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">Pending Requests</h6>
                    <h2 class="fw-bold mb-0"><?php echo $stats['pending']; ?></h2>
                </div>
                <div class="bg-warning text-white p-3 rounded-circle">
                    <i class="fas fa-clock fa-2x"></i>
                </div>
            </div>
            <a href="manage_bookings.php" class="stretched-link"></a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 bg-primary bg-opacity-10">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">Today's Trips</h6>
                    <h2 class="fw-bold mb-0"><?php echo $stats['today']; ?></h2>
                </div>
                <div class="bg-primary text-white p-3 rounded-circle">
                    <i class="fas fa-route fa-2x"></i>
                </div>
            </div>
            <a href="manage_bookings.php" class="stretched-link"></a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 bg-success bg-opacity-10">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-secondary text-uppercase small fw-bold">Monthly Revenue</h6>
                    <h2 class="fw-bold mb-0"><?php echo format_currency($stats['revenue']); ?></h2>
                </div>
                <div class="bg-success text-white p-3 rounded-circle">
                    <i class="fas fa-money-bill-wave fa-2x"></i>
                </div>
            </div>
            <a href="reports.php" class="stretched-link"></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0">Recent Booking Requests</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light px-3">
                        <tr>
                            <th class="px-4">Customer</th>
                            <th>Trip</th>
                            <th>Status</th>
                            <th class="text-end px-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_bookings as $b): ?>
                            <tr>
                                <td class="px-4">
                                    <div class="fw-bold"><?php echo $b['customer_name']; ?></div>
                                    <div class="small text-muted"><?php echo date('M d, Y', strtotime($b['created_at'])); ?></div>
                                </td>
                                <td>
                                    <div class="small fw-bold"><?php echo $b['pickup_location']; ?></div>
                                    <div class="small text-muted">To: <?php echo $b['destination']; ?></div>
                                </td>
                                <td><?php echo get_status_badge($b['status']); ?></td>
                                <td class="text-end px-4">
                                    <a href="manage_bookings.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-primary">Review</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_bookings)): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No bookings yet</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-0 text-center py-3">
                <a href="manage_bookings.php" class="text-primary text-decoration-none small fw-bold">View All Bookings <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4 p-4 text-center">
            <h5 class="fw-bold mb-4">Quick Management</h5>
            <div class="d-grid gap-2">
                <a href="manage_buses.php" class="btn btn-outline-primary py-3">
                    <i class="fas fa-bus-alt me-2"></i> Manage Fleet
                </a>
                <a href="manage_drivers.php" class="btn btn-outline-primary py-3">
                    <i class="fas fa-id-card me-2"></i> Manage Drivers
                </a>
                <a href="reports.php" class="btn btn-outline-success py-3">
                    <i class="fas fa-chart-line me-2"></i> Revenue Reports
                </a>
            </div>
        </div>
        
        <div class="bg-primary bg-opacity-75 text-white p-4 rounded-4 shadow-sm text-center">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <h5 class="fw-bold">Administrator Hint</h5>
            <p class="small mb-0">New bookings appear as 'Pending'. You must assign a driver and a bus to approve them. Once approved, the driver will see it in their dashboard.</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
