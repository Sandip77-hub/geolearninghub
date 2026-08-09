<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$type = $_GET['type'] ?? 'mcq';

/* ❌ invalidate old approval */
mysqli_query($conn,"
UPDATE payment_verification
SET cycle_completed=1
WHERE user_id='$user_id'
AND status='Approved'
ORDER BY id DESC
LIMIT 1
");

/* ❌ clear exam session */
mysqli_query($conn,"
DELETE FROM exam_sessions WHERE user_id='$user_id'
");

mysqli_query($conn,"
DELETE FROM theory_exam_sessions WHERE user_id='$user_id'
");

/* redirect to exam page */
header("Location: exam.php");
exit;
?>