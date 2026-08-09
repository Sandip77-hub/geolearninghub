<?php

session_start();
include("../includes/db.php");

$user_id = $_SESSION['user_id'];

$type = $_GET['type'];

$check = mysqli_query($conn,"
SELECT *
FROM exam_verification
WHERE user_id='$user_id'
ORDER BY id DESC
LIMIT 1
");

if(mysqli_num_rows($check)==0){

    header("Location: exam_verification.php");
    exit;
}

$row = mysqli_fetch_assoc($check);

if($row['status']=='Pending'){

    die("
    <h2>Verification Pending</h2>
    <p>Please wait for admin approval.</p>
    ");
}

if($row['status']=='Rejected'){

    die("
    <h2>Verification Rejected</h2>
    <p>Please contact admin.</p>
    ");
}

if($row['status']=='Approved'){

    if($type=='mcq'){
        header("Location: mcq_exam.php");
    }else{
        header("Location: theory_exam.php");
    }

    exit;
}
?>