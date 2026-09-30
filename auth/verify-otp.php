<?php
session_start();
include("../includes/db.php");

// 1. Detect which action flow the user is currently performing
$mode = null;
if (isset($_SESSION['pending_user'])) {
    $mode = 'register';
    $user_data = $_SESSION['pending_user'];
} elseif (isset($_SESSION['reset_user'])) {
    $mode = 'reset';
    $user_data = $_SESSION['reset_user'];
} else {
    // If no valid session exists, send back to login
    header("Location: login.php");
    exit;
}

if (isset($_POST['verify'])) {
    $entered_otp = trim($_POST['otp']);
    $stored_otp  = (string)$user_data['otp'];

    if (empty($entered_otp)) {
        $error = "Please enter the OTP.";
    } elseif (time() > $user_data['otp_expiry']) {
        $error = "OTP has expired. Please try again.";
        unset($_SESSION['pending_user'], $_SESSION['reset_user']);
    } elseif ($entered_otp !== $stored_otp) { 
        $error = "Invalid OTP code. Please check your email.";
    } else {
        // --- OTP IS VALID ---
        if ($mode === 'register') {
            // Flow A: Registration -> Insert user into Database
            $insert_stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($insert_stmt, "sss", $user_data['name'], $user_data['email'], $user_data['password']);

            if (mysqli_stmt_execute($insert_stmt)) {
                mysqli_stmt_close($insert_stmt);
                unset($_SESSION['pending_user']); // Clear temporary registration data

                header("Location: login.php?success=verified");
                exit;
            } else {
                $error = "Database error. Failed to create account.";
                mysqli_stmt_close($insert_stmt);
            }
        } elseif ($mode === 'reset') {
            // Flow B: Password Reset -> Set verification flag and redirect to reset page
            $_SESSION['reset_user']['otp_verified'] = true;

            header("Location: reset_password.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP | GeoLearning Hub</title>
    <link rel="icon" type="image/png" href="../assets/images/logo.png">
    <style>
        body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #e2e8f0; height: 100vh; display: flex; justify-content: center; align-items: center; }
        .form-box { width: 400px; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); padding: 35px; box-sizing: border-box; }
        .logo-wrapper { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .logo-wrapper img { height: 45px; }
        .logo-wrapper span { font-size: 20px; font-weight: bold; color: #1e293b; letter-spacing: -0.5px; }
        h2 { margin: 0 0 5px 0; color: #1e293b; font-size: 22px; }
        p { color: #64748b; font-size: 14px; margin-bottom: 20px; }
        hr { border: 0; border-top: 1px solid #e2e8f0; margin-bottom: 25px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #334155; font-size: 14px; }
        input { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; text-align: center; font-size: 20px; letter-spacing: 6px; }
        button { width: 100%; padding: 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; transition: background 0.2s; }
        button:hover { background: #2563eb; }
        .error { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; text-align: center; }
    </style>
</head>
<body>

<div class="form-box">
    <div class="logo-wrapper">
        <img src="../assets/images/logo.png" alt="Logo">
        <span>GeoLearning Hub</span>
    </div>
    
    <h2><?php echo ($mode === 'reset') ? 'VERIFY RESET CODE' : 'VERIFY EMAIL'; ?></h2>
    <p>We've sent a 6-digit OTP code to <br><strong><?php echo htmlspecialchars($user_data['email']); ?></strong></p>
    <hr>

    <?php if (isset($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Enter 6-Digit Code</label>
        <input type="text" name="otp" maxlength="6" required pattern="\d{6}" autocomplete="off">
        <button type="submit" name="verify">
            <?php echo ($mode === 'reset') ? 'Verify & Continue' : 'Verify & Create Account'; ?>
        </button>
    </form>
</div>

</body>
</html>