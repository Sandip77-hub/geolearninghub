<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Redirect back helper to avoid getting stuck on a blank white page on error
function redirectWithError($errorType) {
    header("Location: profile.php?upload_error=" . urlencode($errorType));
    exit;
}

if(!isset($_FILES['photo']) || $_FILES['photo']['error'] != 0){
    redirectWithError("file_error");
}

$file = $_FILES['photo'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','gif','webp'];

if(!in_array($ext, $allowed)){
    redirectWithError("invalid_type");
}

// 10MB limit check
if($file['size'] > 10 * 1024 * 1024){
    redirectWithError("too_large");
}

$filename = "user_" . $user_id . "_" . time() . "." . $ext;
$upload_dir = "../uploads/";

// Ensure the target upload folder exists on your XAMPP server
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$path = $upload_dir . $filename;

/* MOVE FILE FROM TEMP WINDOWS MEMORY TO XAMPP FOLDER */
if(!move_uploaded_file($file['tmp_name'], $path)){
    redirectWithError("upload_failed");
}

/* GET OLD PHOTO TO DELETE IT & CLEAN UP DISK SPACE */
$old_query = mysqli_query($conn, "SELECT photo FROM user_profiles WHERE user_id='$user_id'");
$old = mysqli_fetch_assoc($old_query);

if($old && !empty($old['photo'])){
    $oldPath = $upload_dir . $old['photo'];
    if(file_exists($oldPath)){
        unlink($oldPath);
    }
}

/* ✅ FIXED: CHECK IF PROFILE ROW EXISTS BEFORE RUNNING QUERIES */
$check_profile = mysqli_query($conn, "SELECT id FROM user_profiles WHERE user_id='$user_id'");

if(mysqli_num_rows($check_profile) > 0) {
    // If profile row exists, update the photo column string mapping
    mysqli_query($conn, "UPDATE user_profiles SET photo='$filename', updated_at=NOW() WHERE user_id='$user_id'");
} else {
    // If new user has no profile row yet, insert a completely new row mapping cleanly
    mysqli_query($conn, "INSERT INTO user_profiles (user_id, photo, description, education, contact) VALUES ('$user_id', '$filename', '', '', '')");
}

// Success redirection back to view profile layout change updates
header("Location: profile.php?upload=success");
exit;
?>