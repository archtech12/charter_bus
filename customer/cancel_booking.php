<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['customer']);

if (isset($_GET['id'])) {
    $booking_id = (int)$_GET['id'];
    $customer_id = $_SESSION['user_id'];

    // Only allow cancelling if status is pending and it belongs to the customer
    $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND customer_id = ? AND status = 'pending'");
    $stmt->bind_param("ii", $booking_id, $customer_id);
    
    if ($stmt->execute()) {
        header("Location: my_bookings.php?msg=cancelled");
    } else {
        header("Location: my_bookings.php?error=failed");
    }
    $stmt->close();
} else {
    header("Location: my_bookings.php");
}
?>
