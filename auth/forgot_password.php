<?php
session_start();
include("../includes/db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

if(isset($_POST['find_account'])){
    $email = trim($_POST['email']);

    if(empty($email)){
        $error = "Please enter your email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // FIX 1: Fetch full_name and email alongside id
        $stmt = mysqli_prepare($conn, "SELECT id, full_name, email FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result) > 0){
            $user = mysqli_fetch_assoc($result);
            $name = $user['full_name']; // FIX 2: Correct column name

            $otp = rand(100000, 999999);
            $otp_expiry = time() + (10 * 60); // 10 minutes expiry

            $_SESSION['reset_user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'name' => $name,
                'otp' => $otp,
                'otp_expiry' => $otp_expiry
            ];

            mysqli_stmt_close($stmt);

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host       = 'mail.geolearninghub.com'; 
                $mail->SMTPAuth   = true;
                $mail->Username   = 'admin@geolearninghub.com'; 
                $mail->Password   = 'eiuFhtbCi8NVcpf'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = 465;

                $mail->setFrom('admin@geolearninghub.com', 'GeoLearning Hub');
                $mail->addAddress($email, $name);

                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Code - GeoLearning Hub';
                $mail->Body    = "
                    <h2>Hello $name,</h2>
                    <p>We received a request to reset your password. Use the following OTP code to proceed:</p>
                    <h1 style='color: #3b82f6; letter-spacing: 2px;'>$otp</h1>
                    <p>This code is valid for 10 minutes. If you did not request this, please ignore this email.</p>
                ";

                $mail->send();

                // FIX 3: Point to the unified verify-otp.php file
                header("Location: verify-otp.php");
                exit;

            } catch (Exception $e) {
                $error = "Could not send OTP. Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            $error = "No user found with that email address.";
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password | GeoLearning Hub</title>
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
        
        <h2>FORGOT PASSWORD</h2>
        <p class="subtitle">Enter your registered email address to receive an OTP.</p>
        <hr>

        <?php if(isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Email Address</label>
            <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" placeholder="Enter your email" required>

            <button type="submit" name="find_account">Send Verification Code</button>
        </form>
    </div>
    
    <div class="footer-link">
        Remembered your password? <a href="login.php" style="text-decoration:none; color:#3b82f6;">Login here</a>
    </div>
</div>

</body>
</html>