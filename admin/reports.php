<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['admin']);

$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

// Revenue summary for the month
$res_rev = $conn->query("SELECT SUM(total_price) as total FROM bookings WHERE (status = 'approved' OR status = 'completed') AND trip_date LIKE '$month%'");
$monthly_revenue = $res_rev->fetch_assoc()['total'] ?? 0;

// Booking counts by status
$res_counts = $conn->query("SELECT status, COUNT(*) as count FROM bookings WHERE trip_date LIKE '$month%' GROUP BY status");
$status_data = [];
while($row = $res_counts->fetch_assoc()) {
    $status_data[$row['status']] = $row['count'];
}

// Recent earnings list
$res_list = $conn->query("SELECT b.*, u.name as customer FROM bookings b JOIN users u ON b.customer_id = u.id WHERE (b.status = 'approved' OR b.status = 'completed') AND b.trip_date LIKE '$month%' ORDER BY b.trip_date DESC");

include '../includes/header.php';
?>

<div class="row mb-4 align-items-end">
    <div class="col-md-6">
        <h2 class="fw-bold">Reports & Analytics</h2>
        <p class="text-secondary">Track revenue and booking performance.</p>
    </div>
    <div class="col-md-6">
        <form action="reports.php" method="GET" class="d-flex justify-content-md-end gap-2">
            <input type="month" name="month" class="form-control w-auto" value="<?php echo $month; ?>">
            <button type="submit" class="btn btn-primary px-4">Filter</button>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 text-center">
            <h1 class="fw-bold text-primary mb-1"><?php echo array_sum($status_data); ?></h1>
            <p class="text-secondary small text-uppercase mb-0">Total Requests</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 text-center">
            <h1 class="fw-bold text-success mb-1"><?php echo $status_data['completed'] ?? 0; ?></h1>
            <p class="text-secondary small text-uppercase mb-0">Completed Trips</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4 text-center bg-primary text-white">
            <h1 class="fw-bold mb-1"><?php echo format_currency($monthly_revenue); ?></h1>
            <p class="text-white text-opacity-75 small text-uppercase mb-0">Monthly Revenue (Approved/Completed)</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0">Revenue Breakdown (<?php echo date('F Y', strtotime($month)); ?>)</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4">Date</th>
                            <th>Customer</th>
                            <th>Total Price</th>
                            <th class="text-end px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $res_list->fetch_assoc()): ?>
                            <tr>
                                <td class="px-4"><?php echo date('d M', strtotime($row['trip_date'])); ?></td>
                                <td class="fw-bold"><?php echo $row['customer']; ?></td>
                                <td><?php echo format_currency($row['total_price']); ?></td>
                                <td class="text-end px-4"><?php echo get_status_badge($row['status']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if($res_list->num_rows == 0): ?>
                            <tr><td colspan="4" class="text-center py-5 text-muted">No records found for this period.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-4">Status Distribution</h5>
            <div class="d-flex flex-column gap-3">
                <?php 
                $statuses = ['pending', 'approved', 'rejected', 'completed', 'cancelled'];
                $colors = ['warning', 'info', 'dark', 'success', 'danger'];
                $total = array_sum($status_data) ?: 1;
                
                foreach($statuses as $index => $s):
                    $count = $status_data[$s] ?? 0;
                    $percent = ($count / $total) * 100;
                ?>
                    <div>
                        <div class="d-flex justify-content-between mb-1 small">
                            <span class="text-capitalize"><?php echo $s; ?></span>
                            <span class="fw-bold"><?php echo $count; ?></span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-<?php echo $colors[$index]; ?>" style="width: <?php echo $percent; ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
