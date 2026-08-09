<?php

session_start();

/* =========================
   IF USER ALREADY LOGGED IN
========================= */
if(isset($_SESSION['user_id'])){

    header("Location: dashboard/dashboard.php");
    exit;
}

/* =========================
   OTHERWISE GO TO REGISTER
========================= */
header("Location: auth/register.php");
exit;

?>