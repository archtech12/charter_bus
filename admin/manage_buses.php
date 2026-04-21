<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['admin']);

$error = '';
$success = '';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bus_number = sanitize($_POST['bus_number']);
    $capacity = (int)$_POST['capacity'];
    $amenities = sanitize($_POST['amenities']);
    $hourly_rate = (float)$_POST['hourly_rate'];
    $status = $_POST['status'];

    if (isset($_POST['add_bus'])) {
        $stmt = $conn->prepare("INSERT INTO buses (bus_number, capacity, amenities, hourly_rate, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sisds", $bus_number, $capacity, $amenities, $hourly_rate, $status);
        if ($stmt->execute()) $success = "Bus added successfully!";
        else $error = "Failed to add bus.";
    } elseif (isset($_POST['edit_bus'])) {
        $id = (int)$_POST['bus_id'];
        $stmt = $conn->prepare("UPDATE buses SET bus_number=?, capacity=?, amenities=?, hourly_rate=?, status=? WHERE id=?");
        $stmt->bind_param("sisdsi", $bus_number, $capacity, $amenities, $hourly_rate, $status, $id);
        if ($stmt->execute()) $success = "Bus updated successfully!";
        else $error = "Failed to update bus.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM buses WHERE id=$id");
    header("Location: manage_buses.php?msg=deleted");
    exit();
}

// Fetch all buses
$buses = $conn->query("SELECT * FROM buses ORDER BY id DESC");

include '../includes/header.php';
?>

<div class="row mb-4 align-items-center">
    <div class="col-6">
        <h2 class="fw-bold">Manage Fleet</h2>
    </div>
    <div class="col-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBusModal">
            <i class="fas fa-plus me-2"></i>Add New Bus
        </button>
    </div>
</div>

<?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>
<?php if ($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="px-4">Bus Number</th>
                    <th>Capacity</th>
                    <th>Rate/Hr</th>
                    <th>Amenities</th>
                    <th>Status</th>
                    <th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($bus = $buses->fetch_assoc()): ?>
                    <tr>
                        <td class="px-4 fw-bold text-primary"><?php echo $bus['bus_number']; ?></td>
                        <td><?php echo $bus['capacity']; ?> Seats</td>
                        <td><?php echo format_currency($bus['hourly_rate']); ?></td>
                        <td class="small text-secondary"><?php echo $bus['amenities']; ?></td>
                        <td>
                            <?php 
                            $badge = 'bg-success';
                            if ($bus['status'] == 'on_trip') $badge = 'bg-primary';
                            if ($bus['status'] == 'maintenance') $badge = 'bg-danger';
                            ?>
                            <span class="badge <?php echo $badge; ?>"><?php echo ucfirst(str_replace('_', ' ', $bus['status'])); ?></span>
                        </td>
                        <td class="text-end px-4">
                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editBusModal<?php echo $bus['id']; ?>">Edit</button>
                            <a href="manage_buses.php?delete=<?php echo $bus['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this bus?')">Delete</a>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editBusModal<?php echo $bus['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="manage_buses.php" method="POST">
                                    <input type="hidden" name="bus_id" value="<?php echo $bus['id']; ?>">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Bus: <?php echo $bus['bus_number']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Bus Number</label>
                                            <input type="text" name="bus_number" class="form-control" value="<?php echo $bus['bus_number']; ?>" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <label class="form-label">Capacity (Seats)</label>
                                                <input type="number" name="capacity" class="form-control" value="<?php echo $bus['capacity']; ?>" required>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <label class="form-label">Hourly Rate (₦)</label>
                                                <input type="number" name="hourly_rate" class="form-control" value="<?php echo $bus['hourly_rate']; ?>" step="0.01" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Amenities</label>
                                            <textarea name="amenities" class="form-control" rows="2"><?php echo $bus['amenities']; ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="available" <?php if ($bus['status'] == 'available') echo 'selected'; ?>>Available</option>
                                                <option value="on_trip" <?php if ($bus['status'] == 'on_trip') echo 'selected'; ?>>On Trip</option>
                                                <option value="maintenance" <?php if ($bus['status'] == 'maintenance') echo 'selected'; ?>>Maintenance</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="edit_bus" class="btn btn-primary">Save Changes</button>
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

<!-- Add Modal -->
<div class="modal fade" id="addBusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="manage_buses.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add New Bus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Bus Number</label>
                        <input type="text" name="bus_number" class="form-control" placeholder="e.g. BUS-101" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Capacity (Seats)</label>
                            <input type="number" name="capacity" class="form-control" placeholder="50" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Hourly Rate (₦)</label>
                            <input type="number" name="hourly_rate" class="form-control" placeholder="5000" step="0.01" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amenities</label>
                        <textarea name="amenities" class="form-control" rows="2" placeholder="AC, WiFi, Restroom..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="available">Available</option>
                            <option value="on_trip">On Trip</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_bus" class="btn btn-primary">Add Bus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
