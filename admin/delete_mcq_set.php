<?php
include("../includes/db.php");

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    // delete set
    mysqli_query($conn,"DELETE FROM mcq_question_sets WHERE id=$id");

    // delete mapping
    mysqli_query($conn,"DELETE FROM mcq_set_questions WHERE set_id=$id");

    header("Location: questions_bank.php?msg=deleted");
    exit;
}
?>