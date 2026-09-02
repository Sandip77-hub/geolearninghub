<?php
session_start();
include("../includes/db.php");

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // Ensure Composer autoload path is correct

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($name) || empty($email) || empty($password)){
        $error = "Please fill all fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        // Check if email already exists in DB
        $check_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if(mysqli_stmt_num_rows($check_stmt) > 0){
            $error = "Email already exists";
            mysqli_stmt_close($check_stmt);
        } else {
            mysqli_stmt_close($check_stmt);

            // Generate 6-digit OTP and set 10-min expiry
            $otp = rand(100000, 999999);
            $otp_expiry = time() + (10 * 60);

            // Store user details & OTP in Session temporarily
            $_SESSION['pending_user'] = [
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'otp' => $otp,
                'otp_expiry' => $otp_expiry
            ];

            // Send OTP Email via PHPMailer
            $mail = new PHPMailer(true);

            try {
                // cPanel SMTP Server Settings
                $mail->isSMTP();
                $mail->Host       = 'mail.geolearninghub.com'; 
                $mail->SMTPAuth   = true;
                $mail->Username   = 'admin@geolearninghub.com'; 
                $mail->Password   = 'eiuFhtbCi8NVcpf'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = 465;

                // Recipients & Content
                $mail->setFrom('admin@geolearninghub.com', 'GeoLearning Hub');
                $mail->addAddress($email, $name);

                $mail->isHTML(true);
                $mail->Subject = 'Verify Your Email - GeoLearning Hub';
                $mail->Body    = "
                    <h2>Hello $name,</h2>
                    <p>Thank you for signing up for GeoLearning Hub. Your OTP code for email verification is:</p>
                    <h1 style='color: #3b82f6; letter-spacing: 2px;'>$otp</h1>
                    <p>This code is valid for 10 minutes. Do not share this code with anyone.</p>
                ";

                $mail->send();

                // Redirect to OTP verification page
                header("Location: verify-otp.php");
                exit;

            } catch (Exception $e) {
                $error = "Could not send verification email. Mailer Error: {$mail->ErrorInfo}";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register | GeoLearning Hub</title>
<link rel="icon" type="image/png" href="../assets/images/logo.png">
<!-- Added Font Awesome -->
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
        
        <h2>CREATE ACCOUNT</h2>
        <p class="subtitle">Join our community to start learning.</p>
        <hr>

        <?php if(isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>

            <label>Email Address</label>
            <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>

            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="passwordField" minlength="8" required>
                <i class="fa fa-eye toggle-password" id="toggleIcon" onclick="togglePassword()"></i>
            </div>

            <button type="submit" name="register">Register</button>
        </form>
    </div>
    
    <div class="footer-link">
        Already have an account? <a href="login.php" style="text-decoration:none; color:#3b82f6;">Login here</a>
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