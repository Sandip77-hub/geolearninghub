<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    echo "unauthorized";
    exit;
}

$user_id = $_SESSION['user_id'];
$type = $_POST['type'] ?? '';
$value = mysqli_real_escape_string($conn, trim($_POST['value'] ?? ''));

if (empty($type)) {
    echo "failed";
    exit;
}

// Map the incoming types to your database columns
$column = '';
if ($type === 'education') {
    $column = 'education';
} elseif ($type === 'contact') {
    $column = 'contact';
} elseif ($type === 'bio') {
    $column = 'description';
}

if (empty($column)) {
    echo "invalid_type";
    exit;
}

// Check if a profile row already exists for this user
$check = mysqli_query($conn, "SELECT id FROM user_profiles WHERE user_id = '$user_id'");

if (mysqli_num_rows($check) > 0) {
    // Row exists -> Update it
    $query = "UPDATE user_profiles SET $column = '$value' WHERE user_id = '$user_id'";
} else {
    // No row exists -> Create it dynamically
    $query = "INSERT INTO user_profiles (user_id, $column) VALUES ('$user_id', '$value')";
}

if (mysqli_query($conn, $query)) {
    echo "success";
} else {
    echo "database_error";
}
?>