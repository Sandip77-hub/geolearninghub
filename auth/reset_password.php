<?php
session_start();
include("../includes/db.php");

// Guard access: If there is no active verification session, kick them back
if(!isset($_SESSION['reset_user_id'])){
    header("Location: forgot_password.php");
    exit;
}

if(isset($_POST['update_password'])){
    $new_pass = trim($_POST['new_password']);
    $confirm_pass = trim($_POST['confirm_password']);
    $user_id = $_SESSION['reset_user_id'];

    if($new_pass !== $confirm_pass) {
        $error = "Passwords do not match!";
    } elseif(strlen($new_pass) < 8) { // Updated to 8 characters
        $error = "Password must be at least 8 characters long.";
    } else {
        // Encrypt the password
        $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
        
        // SECURITY FIX: Using Prepared Statement for the UPDATE
        $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $hashed_password, $user_id);
        
        if(mysqli_stmt_execute($stmt)){
            $success = "Password updated! Redirecting to login...";
            
            // Clear temporary reset token data
            unset($_SESSION['reset_user_id']);
            
            // Automatically jump back to login page after 2 seconds
            header("refresh:2; url=login.php");
        } else {
            $error = "Database update failed. Try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Set New Password</title>
<style>
body{ margin:0; font-family:Arial; background:#f1f5f9; }
.container{ height:100vh; display:flex; justify-content:center; align-items:center; }
.form-box{ width:400px; background:white; padding:35px; border-radius:12px; box-shadow:0px 6px 20px rgba(0,0,0,0.1); }
h2{ text-align:center; margin-bottom:15px; }
p{ text-align:center; color:#64748b; font-size:14px; margin-bottom:25px; }
input{ width:100%; padding:14px; margin-bottom:15px; border:1px solid #cbd5e1; border-radius:8px; font-size:15px; box-sizing: border-box; }
button{ width:100%; padding:14px; background:#16a34a; color:white; border:none; border-radius:8px; font-size:16px; cursor:pointer; }
button:hover{ background:#15803d; }
.error{ background:#fee2e2; color:#b91c1c; padding:10px; border-radius:8px; margin-bottom:15px; }
.success{ background:#dcfce7; color:#166534; padding:10px; border-radius:8px; margin-bottom:15px; }
</style>
</head>
<body>

<div class="container">
<div class="form-box">

<h2>New Password</h2>
<p>Provide a secure replacement password (min 8 characters) for your account.</p>

<?php if(isset($error)): ?>
<div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if(isset($success)): ?>
<div class="success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<?php if(!isset($success)): ?>
<form method="POST">
    <input type="password" name="new_password" placeholder="New Password" minlength="8" required>
    <input type="password" name="confirm_password" placeholder="Confirm New Password" minlength="8" required>
    <button type="submit" name="update_password">Save & Update</button>
</form>
<?php endif; ?>

</div>
</div>

</body>
</html>