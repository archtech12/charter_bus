<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

check_role(['driver']);

if (isset($_GET['id']) && isset($_GET['status'])) {
    $booking_id = (int)$_GET['id'];
    $new_status = $_GET['status'];
    
    // Validate status
    if (!in_array($new_status, ['ongoing', 'completed'])) {
        header("Location: dashboard.php?error=invalid_status");
        exit();
    }

    // Find the internal driver ID for this user to ensure they own the trip
    $user_id = $_SESSION['user_id'];
    $res_d = $conn->query("SELECT id FROM drivers WHERE user_id = $user_id");
    $driver = $res_d->fetch_assoc();
    $driver_id = $driver['id'] ?? 0;

    // Update booking status
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ? AND driver_id = ?");
    $stmt->bind_param("sii", $new_status, $booking_id, $driver_id);
    
    if ($stmt->execute()) {
        // Also update driver/bus status based on trip status
        $res_b = $conn->query("SELECT bus_id FROM bookings WHERE id = $booking_id");
        $trip_info = $res_b->fetch_assoc();
        $bus_id = $trip_info['bus_id'];

        if ($new_status == 'ongoing') {
            $conn->query("UPDATE drivers SET status = 'on_trip' WHERE id = $driver_id");
            $conn->query("UPDATE buses SET status = 'on_trip' WHERE id = $bus_id");
        } elseif ($new_status == 'completed') {
            $conn->query("UPDATE drivers SET status = 'available' WHERE id = $driver_id");
            $conn->query("UPDATE buses SET status = 'available' WHERE id = $bus_id");
        }

        header("Location: dashboard.php?msg=updated");
    } else {
        header("Location: dashboard.php?error=failed");
    }
} else {
    header("Location: dashboard.php");
}
?>
