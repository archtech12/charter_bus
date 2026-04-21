<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    redirect_by_role($_SESSION['role']);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                redirect_by_role($user['role']);
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found.";
        }
        $stmt->close();
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center py-5">
    <div class="col-md-5">
        <div class="card shadow border-0 p-4">
            <div class="text-center mb-4">
                <i class="fas fa-bus-alt fa-3x text-primary mb-3"></i>
                <h2 class="fw-bold">Sign In</h2>
                <p class="text-secondary">Access your charter booking account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control border-start-0" placeholder="name@example.com" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Login</button>
                <div class="text-center">
                    <p class="mb-0 text-secondary">Don't have an account? <a href="register.php" class="text-primary text-decoration-none fw-bold">Register here</a></p>
                </div>
            </form>
        </div>
        
        <div class="mt-4 p-3 bg-light border rounded small">
            <p class="mb-1 text-center fw-bold">Demo Credentials:</p>
            <div class="row text-center">
                <div class="col-4"><strong>Admin:</strong> admin@buscompany.com</div>
                <div class="col-4"><strong>Driver:</strong> driver1@buscompany.com</div>
                <div class="col-4"><strong>Customer:</strong> customer@test.com</div>
            </div>
            <p class="mt-1 mb-0 text-center text-muted">Password for all: <strong>password123</strong></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
