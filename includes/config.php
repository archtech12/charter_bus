<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$db_host = 'localhost';
$db_user = 'root'; // default XAMPP user
$db_pass = ''; // default XAMPP password
$db_name = 'bus_booking_system';

// Define the base URL of the project
$project_folder = 'charter_bus'; 
define('BASE_URL', '/' . $project_folder . '/');

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
