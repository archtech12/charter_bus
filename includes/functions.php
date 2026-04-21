<?php
// Function to sanitize user input to prevent XSS
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Function to redirect users based on role
function redirect_by_role($role) {
    switch ($role) {
        case 'admin':
            header("Location: admin/dashboard.php");
            break;
        case 'driver':
            header("Location: driver/dashboard.php");
            break;
        case 'customer':
            header("Location: customer/dashboard.php");
            break;
        default:
            header("Location: index.php");
    }
    exit();
}

// Function to check role access
function check_role($allowed_roles) {
    if (!is_logged_in()) {
        header("Location: ../login.php");
        exit();
    }
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: ../index.php?error=unauthorized");
        exit();
    }
}

// Function to format currency
function format_currency($amount) {
    return "₦" . number_format($amount, 2);
}

// Function to get booking status badge
function get_status_badge($status) {
    switch ($status) {
        case 'pending':
            return '<span class="badge bg-warning text-dark">Pending</span>';
        case 'approved':
            return '<span class="badge bg-info text-white">Approved</span>';
        case 'ongoing':
            return '<span class="badge bg-primary">Ongoing</span>';
        case 'completed':
            return '<span class="badge bg-success">Completed</span>';
        case 'cancelled':
            return '<span class="badge bg-danger">Cancelled</span>';
        case 'rejected':
            return '<span class="badge bg-dark">Rejected</span>';
        default:
            return '<span class="badge bg-secondary">' . $status . '</span>';
    }
}
?>
