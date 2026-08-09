<?php
// Force connection over port 3307 and use the correct database name
$conn = mysqli_connect("localhost", "root", "", "loksewa_exam", 3307);

// If the database doesn't exist yet, this block will catch it and tell us cleanly
if (!$conn) {
    die("Database routing connection failed: " . mysqli_connect_error());
}
?>