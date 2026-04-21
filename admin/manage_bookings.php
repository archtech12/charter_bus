<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['admin']);

$error = '';
$success = '';

// Handle Approval/Rejection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_booking'])) {
    $booking_id = (int)$_POST['booking_id'];
    $new_status = $_POST['status'];
    $driver_id = isset($_POST['driver_id']) ? (int)$_POST['driver_id'] : null;
    $bus_id = (int)$_POST['bus_id'];

    if ($new_status == 'approved' && empty($driver_id)) {
        $error = "Please assign a driver before approving.";
    } else {
        $stmt = $conn->prepare("UPDATE bookings SET status=?, driver_id=?, bus_id=? WHERE id=?");
        $stmt->bind_param("siii", $new_status, $driver_id, $bus_id, $booking_id);
        
        if ($stmt->execute()) {
            $success = "Booking " . $new_status . " successfully!";
        } else {
            $error = "Failed to update booking.";
        }
    }
}

// Fetch available drivers and buses for assignment
$available_drivers = $conn->query("SELECT id, name FROM drivers WHERE status = 'available'");
$available_buses = $conn->query("SELECT id, bus_number FROM buses WHERE status = 'available'");

// Fetch all bookings with relations
$query = "SELECT b.*, u.name as customer, bus.bus_number, d.name as driver 
          FROM bookings b 
          JOIN users u ON b.customer_id = u.id 
          JOIN buses bus ON b.bus_id = bus.id 
          LEFT JOIN drivers d ON b.driver_id = d.id 
          ORDER BY b.created_at DESC";
$bookings = $conn->query($query);

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold">Manage Bookings</h2>
        <p class="text-secondary">Process customer booking requests and assign trips.</p>
    </div>
</div>

<?php if ($error): ?> <div class="alert alert-danger px-4"><?php echo $error; ?></div> <?php endif; ?>
<?php if ($success): ?> <div class="alert alert-success px-4"><?php echo $success; ?></div> <?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="px-4">Customer/ID</th>
                    <th>Trip Details</th>
                    <th>Bus & Driver</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th class="text-end px-4">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($b = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td class="px-4">
                            <div class="fw-bold"><?php echo $b['customer']; ?></div>
                            <small class="text-muted text-uppercase">ID: #BK-0<?php echo $b['id']; ?></small>
                        </td>
                        <td>
                            <div class="small fw-bold"><?php echo $b['pickup_location']; ?> → <?php echo $b['destination']; ?></div>
                            <div class="small text-muted"><?php echo date('d M Y', strtotime($b['trip_date'])); ?> @ <?php echo $b['trip_time']; ?> (<?php echo $b['duration_hours']; ?>h)</div>
                        </td>
                        <td>
                            <div class="small"><strong>Bus:</strong> <?php echo $b['bus_number']; ?></div>
                            <div class="small"><strong>Driver:</strong> <?php echo $b['driver'] ?: '<span class="text-danger">Not Assigned</span>'; ?></div>
                        </td>
                        <td class="fw-bold"><?php echo format_currency($b['total_price']); ?></td>
                        <td><?php echo get_status_badge($b['status']); ?></td>
                        <td class="text-end px-4">
                            <?php if ($b['status'] == 'pending'): ?>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal<?php echo $b['id']; ?>">Review</button>
                            <?php else: ?>
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#reviewModal<?php echo $b['id']; ?>">Details</button>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!-- Review Modal -->
                    <div class="modal fade" id="reviewModal<?php echo $b['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content text-start">
                                <form action="manage_bookings.php" method="POST">
                                    <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                    <input type="hidden" name="bus_id" value="<?php echo $b['bus_id']; ?>">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Review Booking #BK-0<?php echo $b['id']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="bg-light p-3 rounded mb-3 small">
                                            <p class="mb-1"><strong>Customer:</strong> <?php echo $b['customer']; ?></p>
                                            <p class="mb-1"><strong>From:</strong> <?php echo $b['pickup_location']; ?></p>
                                            <p class="mb-1"><strong>To:</strong> <?php echo $b['destination']; ?></p>
                                            <p class="mb-1"><strong>Passengers:</strong> <?php echo $b['passenger_count']; ?></p>
                                            <p class="mb-1"><strong>Requests:</strong> <?php echo $b['special_requests'] ?: 'None'; ?></p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold small">Assign Driver</label>
                                            <select name="driver_id" class="form-select" id="driver_id_select<?php echo $b['id']; ?>" <?php if($b['status'] != 'pending') echo 'disabled'; ?>>
                                                <option value="">-- Select Available Driver --</option>
                                                <?php 
                                                $available_drivers->data_seek(0);
                                                while($d = $available_drivers->fetch_assoc()): 
                                                ?>
                                                    <option value="<?php echo $d['id']; ?>" <?php if($b['driver_id'] == $d['id']) echo 'selected'; ?>><?php echo $d['name']; ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold small">Current Bus</label>
                                            <select name="bus_id" class="form-select" <?php if($b['status'] != 'pending') echo 'disabled'; ?>>
                                                <?php 
                                                $available_buses->data_seek(0);
                                                while($bus = $available_buses->fetch_assoc()): 
                                                ?>
                                                    <option value="<?php echo $bus['id']; ?>" <?php if($b['bus_id'] == $bus['id']) echo 'selected'; ?>><?php echo $bus['bus_number']; ?></option>
                                                <?php endwhile; ?>
                                                <!-- If not in available list but already assigned -->
                                                <?php if($b['status'] != 'available'): ?>
                                                    <option value="<?php echo $b['bus_id']; ?>" selected>Current: <?php echo $b['bus_number']; ?></option>
                                                <?php endif; ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold small">Decision</label>
                                            <select name="status" class="form-select" <?php if($b['status'] != 'pending') echo 'disabled'; ?>>
                                                <option value="pending" <?php if($b['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                                                <option value="approved" <?php if($b['status'] == 'approved') echo 'selected'; ?>>Approve</option>
                                                <option value="rejected" <?php if($b['status'] == 'rejected') echo 'selected'; ?>>Reject</option>
                                                <?php if($b['status'] == 'completed'): ?>
                                                    <option value="completed" selected>Completed</option>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <?php if ($b['status'] == 'pending'): ?>
                                            <button type="submit" name="update_booking" class="btn btn-primary">Process Booking</button>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
