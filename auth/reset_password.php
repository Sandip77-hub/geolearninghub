<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include("../includes/db.php");

// Security Check: Redirect if user didn't complete OTP verification
if (!isset($_SESSION['reset_user']) || !isset($_SESSION['reset_user']['otp_verified'])) {
    header("Location: forgot_password.php");
    exit;
}

$error = "";

if (isset($_POST['reset_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($new_password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $user_id = $_SESSION['reset_user']['id'];

        // Update database
        $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $hashed_password, $user_id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            
            // Clear the reset session
            unset($_SESSION['reset_user']);

            // Redirect to login page with success status
            header("Location: login.php?reset=success");
            exit;
        } else {
            $error = "Database error. Failed to update password.";
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password | GeoLearning Hub</title>
<link rel="icon" type="image/png" href="../assets/images/logo.png">
<style>
    body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #e2e8f0; height: 100vh; display: flex; justify-content: center; align-items: center; }
    .form-box { width: 400px; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); overflow: hidden; }
    .inner-padding { padding: 35px; }
    .logo-wrapper { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
    .logo-wrapper img { height: 45px; }
    .logo-wrapper span { font-size: 20px; font-weight: bold; color: #1e293b; letter-spacing: -0.5px; }
    h2 { margin: 0 0 5px 0; font-size: 22px; color: #1e293b; }
    .subtitle { color: #64748b; margin-bottom: 20px; font-size: 14px; }
    hr { border: 0; border-top: 1px solid #e2e8f0; margin-bottom: 25px; }
    label { display: block; margin-bottom: 8px; font-weight: 600; color: #334155; font-size: 14px; }
    input { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
    button { width: 100%; padding: 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; transition: background 0.2s; }
    button:hover { background: #2563eb; }
    .footer-link { background: #f8fafc; padding: 20px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 14px; }
    .error { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; text-align: center; }
</style>
</head>
<body>

<div class="form-box">
    <div class="inner-padding">
        <div class="logo-wrapper">
            <img src="../assets/images/logo.png" alt="Logo">
            <span>GeoLearning Hub</span>
        </div>
        
        <h2>CREATE NEW PASSWORD</h2>
        <p class="subtitle">Enter your new password below.</p>
        <hr>

        <?php if(!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>New Password</label>
            <input type="password" name="new_password" placeholder="Enter new password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Confirm new password" required>

            <button type="submit" name="reset_password">Update Password</button>
        </form>
    </div>
    
    <div class="footer-link">
        Cancel reset? <a href="login.php" style="text-decoration:none; color:#3b82f6;">Return to Login</a>
    </div>
</div>

</body>
</html>