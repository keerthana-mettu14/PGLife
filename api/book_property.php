<?php
session_start();
header('Content-Type: application/json');

require "../includes/database_connect.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(array("success" => false, "message" => "Please log in first."));
    return;
}

$user_id = (int)$_SESSION['user_id'];
$property_id = isset($_POST['property_id']) ? (int)$_POST['property_id'] : 0;
$move_in_date = isset($_POST['move_in_date']) ? $_POST['move_in_date'] : '';

if ($property_id <= 0 || $move_in_date === '') {
    echo json_encode(array("success" => false, "message" => "Invalid booking details."));
    return;
}

$stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, property_id, move_in_date) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iis", $user_id, $property_id, $move_in_date);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(array("success" => true, "message" => "Booking request saved."));
} else {
    echo json_encode(array("success" => false, "message" => "Could not save booking."));
}