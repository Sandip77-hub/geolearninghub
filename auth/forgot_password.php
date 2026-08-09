<?php
session_start();
include("../includes/db.php");

if(isset($_POST['find_account'])){
    $email = trim($_POST['email']);

    // SECURITY FIX: Using safe prepared statements to avoid SQL Injection
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        
        // Save user identity safely to temporary session
        $_SESSION['reset_user_id'] = $user['id'];
        
        mysqli_stmt_close($stmt);
        
        // Redirect directly to password setup page
        header("Location: reset_password.php");
        exit;
    } else {
        $error = "No user found with that email address.";
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<style>
body{ margin:0; font-family:Arial; background:#f1f5f9; }
.container{ height:100vh; display:flex; justify-content:center; align-items:center; }
.form-box{ width:400px; background:white; padding:35px; border-radius:12px; box-shadow:0px 6px 20px rgba(0,0,0,0.1); }
h2{ text-align:center; margin-bottom:15px; }
p{ text-align:center; color:#64748b; font-size:14px; margin-bottom:25px; }
input{ width:100%; padding:14px; margin-bottom:15px; border:1px solid #cbd5e1; border-radius:8px; font-size:15px; box-sizing: border-box; }
button{ width:100%; padding:14px; background:#2563eb; color:white; border:none; border-radius:8px; font-size:16px; cursor:pointer; }
button:hover{ background:#1d4ed8; }
.error{ background:#fee2e2; color:#b91c1c; padding:10px; border-radius:8px; margin-bottom:15px; }
.link{ text-align:center; margin-top:15px; }
a{ text-decoration:none; color:#2563eb; }
</style>
</head>
<body>

<div class="container">
<div class="form-box">

<h2>Reset Password</h2>
<p>Enter your registered email address to locate your profile.</p>

<?php if(isset($error)): ?>
<div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email Address" required>
    <button type="submit" name="find_account">Verify Email</button>
</form>

<div class="link">
    <a href="login.php">Back to Login</a>
</div>

</div>
</div>

</body>
</html>