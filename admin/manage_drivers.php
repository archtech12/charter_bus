<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['admin']);

$error = '';
$success = '';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $license = sanitize($_POST['license_number']);
    $status = $_POST['status'];

    if (isset($_POST['add_driver'])) {
        $email = sanitize($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        // 1. Create a user account first
        $conn->begin_transaction();
        try {
            $stmt_u = $conn->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, 'driver')");
            $stmt_u->bind_param("ssss", $name, $email, $password, $phone);
            $stmt_u->execute();
            $user_id = $conn->insert_id;

            $stmt_d = $conn->prepare("INSERT INTO drivers (name, phone, license_number, status, user_id) VALUES (?, ?, ?, ?, ?)");
            $stmt_d->bind_param("ssssi", $name, $phone, $license, $status, $user_id);
            $stmt_d->execute();
            
            $conn->commit();
            $success = "Driver added successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Failed to add driver: " . $e->getMessage();
        }
    } elseif (isset($_POST['edit_driver'])) {
        $id = (int)$_POST['driver_id'];
        $stmt = $conn->prepare("UPDATE drivers SET name=?, phone=?, license_number=?, status=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $phone, $license, $status, $id);
        if ($stmt->execute()) $success = "Driver updated successfully!";
        else $error = "Failed to update driver.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Need to find user_id to delete from users too
    $res = $conn->query("SELECT user_id FROM drivers WHERE id=$id");
    if ($row = $res->fetch_assoc()) {
        $u_id = $row['user_id'];
        $conn->query("DELETE FROM users WHERE id=$u_id");
    }
    header("Location: manage_drivers.php?msg=deleted");
    exit();
}

// Fetch all drivers
$drivers = $conn->query("SELECT * FROM drivers ORDER BY id DESC");

include '../includes/header.php';
?>

<div class="row mb-4 align-items-center">
    <div class="col-6">
        <h2 class="fw-bold">Manage Drivers</h2>
    </div>
    <div class="col-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDriverModal">
            <i class="fas fa-plus me-2"></i>Add New Driver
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
                    <th class="px-4">Name</th>
                    <th>Phone</th>
                    <th>License</th>
                    <th>Status</th>
                    <th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($driver = $drivers->fetch_assoc()): ?>
                    <tr>
                        <td class="px-4 fw-bold"><?php echo $driver['name']; ?></td>
                        <td><?php echo $driver['phone']; ?></td>
                        <td><?php echo $driver['license_number']; ?></td>
                        <td>
                            <?php 
                            $badge = 'bg-success';
                            if ($driver['status'] == 'on_trip') $badge = 'bg-primary';
                            if ($driver['status'] == 'off_duty') $badge = 'bg-dark';
                            ?>
                            <span class="badge <?php echo $badge; ?>"><?php echo ucfirst(str_replace('_', ' ', $driver['status'])); ?></span>
                        </td>
                        <td class="text-end px-4">
                            <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editDriverModal<?php echo $driver['id']; ?>">Edit</button>
                            <a href="manage_drivers.php?delete=<?php echo $driver['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this driver?')">Delete</a>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editDriverModal<?php echo $driver['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="manage_drivers.php" method="POST">
                                    <input type="hidden" name="driver_id" value="<?php echo $driver['id']; ?>">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Driver: <?php echo $driver['name']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Full Name</label>
                                            <input type="text" name="name" class="form-control" value="<?php echo $driver['name']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Phone Number</label>
                                            <input type="text" name="phone" class="form-control" value="<?php echo $driver['phone']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">License Number</label>
                                            <input type="text" name="license_number" class="form-control" value="<?php echo $driver['license_number']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="available" <?php if ($driver['status'] == 'available') echo 'selected'; ?>>Available</option>
                                                <option value="on_trip" <?php if ($driver['status'] == 'on_trip') echo 'selected'; ?>>On Trip</option>
                                                <option value="off_duty" <?php if ($driver['status'] == 'off_duty') echo 'selected'; ?>>Off Duty</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="edit_driver" class="btn btn-primary">Save Changes</button>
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
<div class="modal fade" id="addDriverModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="manage_drivers.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add New Driver</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Email (Login UID)</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Temporary Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">License Number</label>
                            <input type="text" name="license_number" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="available">Available</option>
                            <option value="on_trip">On Trip</option>
                            <option value="off_duty">Off Duty</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_driver" class="btn btn-primary">Add Driver</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
