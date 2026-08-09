<?php
session_start();
include("../includes/db.php");

/* =========================
    LOGIN PROCESSING
========================= */
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, full_name, role, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result) > 0){
            $user = mysqli_fetch_assoc($result);
            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                
                header("Location: ../candidate/dashboard.php");
                exit;
            } else {
                $error = "Invalid Password";
            }
        } else {
            $error = "Email not found";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login | GeoLearning Hub</title>
<!-- Added Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    
    /* Password Eye Styling */
    .password-wrapper { position: relative; }
    .password-wrapper input { padding-right: 40px; }
    .toggle-password {
        position: absolute;
        right: 15px;
        top: 13px;
        cursor: pointer;
        color: #64748b;
    }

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
        
        <h2>ACCOUNT LOGIN</h2>
        <p class="subtitle">Sign in to your account to continue.</p>
        <hr>

        <?php if(isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Email Address</label>
            <input type="email" name="email" required>

            <div style="display: flex; justify-content: space-between; align-items: baseline;">
                <label>Password</label>
                <a href="forgot_password.php" style="text-decoration:none; color:#3b82f6; font-size: 13px;font-weight: 600;">Forgot Password?</a>
            </div>
            
            <div class="password-wrapper">
                <input type="password" name="password" id="passwordField" minlength="8" required>
                <!-- Font Awesome icon -->
                <i class="fa fa-eye toggle-password" id="toggleIcon" onclick="togglePassword()"></i>
            </div>

            <button type="submit" name="login">Login</button>
        </form>
    </div>
    
    <div class="footer-link">
        Not registered? <a href="register.php" style="text-decoration:none; color:#3b82f6;">Create a New Account</a>
    </div>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById("passwordField");
    const toggleIcon = document.getElementById("toggleIcon");
    
    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
    } else {
        passwordField.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
    }
}
</script>

</body>
</html>