<?php
session_start();
header('Content-Type: application/json');

require "../includes/database_connect.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(array("success" => false, "message" => "Please log in first."));
    return;
}

$user_id = (int)$_SESSION['user_id'];
$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$college_name = isset($_POST['college_name']) ? trim($_POST['college_name']) : '';

if ($full_name === '' || $phone === '') {
    echo json_encode(array("success" => false, "message" => "Full name and phone number are required."));
    return;
}

$stmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, phone = ?, college_name = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "sssi", $full_name, $phone, $college_name, $user_id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['full_name'] = $full_name;
    echo json_encode(array("success" => true, "message" => "Profile updated!"));
} else {
    echo json_encode(array("success" => false, "message" => "Could not update profile."));
}