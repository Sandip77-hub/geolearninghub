<?php
session_start();
include("../includes/db.php");

$success_msg = "";
$error_msg = "";

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's profile info to pre-fill name if available
$user_query = mysqli_query($conn, "SELECT * FROM user_profiles WHERE user_id='$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$default_name = $_SESSION['user_name'] ?? '';

// Handle Student Query Form Submission
if(isset($_SERVER['REQUEST_METHOD']) && isset($_POST['submit_query'])){
    $name = mysqli_real_escape_string($conn, $_POST['query_name']);
    $message = mysqli_real_escape_string($conn, $_POST['query_message']);

    if(!empty($name) && !empty($message)){
        $query_insert = "INSERT INTO student_queries (user_id, student_name, email, subject, message, status) 
                         VALUES ('$user_id', '$name', '', 'Student Issue', '$message', 'Open')";
        if(mysqli_query($conn, $query_insert)){
            $success_msg = "Your problem has been submitted successfully!";
        } else {
            $error_msg = "Failed to submit. Please try again later.";
        }
    } else {
        $error_msg = "Please fill in all the required fields.";
    }
}

include("../includes/header.php");
?>

<style>
html, body {
    max-width: 100%;
    overflow-x: hidden;
}

.main-container {
    display: flex;
    min-height: calc(100vh - 60px);
    flex-direction: row;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

.content { 
    flex: 1;
    padding: 20px; 
    background-color: #f8fafc;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
}

.contact-card {
    width: 100%;
    max-width: 1000px;
    margin: 30px auto;
    background: white;
    border-radius: 14px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.08);
    padding: 30px;
    box-sizing: border-box;
}

.about-section {
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
}

.about-section h2 {
    margin: 0 0 10px 0;
    font-size: 26px;
    color: #1e293b;
}

.about-section p {
    margin: 0;
    font-size: 15px;
    color: #475569;
    line-height: 1.6;
}

.contact-info {
    margin-bottom: 30px;
    padding-bottom: 25px;
    border-bottom: 1px solid #e2e8f0;
}

.contact-info h3 {
    margin: 0 0 15px 0;
    font-size: 20px;
    color: #1e293b;
}

.info-row {
    margin-top: 12px;
    font-size: 16px;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.query-section {
    margin-bottom: 30px;
    padding-bottom: 25px;
    border-bottom: 1px solid #e2e8f0;
}

.query-section h3 {
    margin: 0 0 10px 0;
    font-size: 20px;
    color: #1e293b;
}

.query-section p {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #334155;
    font-size: 14px;
}

.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 15px;
    box-sizing: border-box;
    outline: none;
}

.form-control:focus { border-color: #2563eb; }

textarea.form-control {
    resize: vertical;
    min-height: 100px;
}

.submit-btn {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    transition: background 0.2s;
}

.submit-btn:hover { background: #1d4ed8; }

.alert-success {
    background: #dcfce7;
    color: #166534;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid #bbf7d0;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid #fecaca;
}

/* ── PAYMENT QR SECTION AT THE LAST ── */
.qr-section-title {
    margin: 0 0 20px 0;
    font-size: 20px;
    color: #1e293b;
}

.qr-grid {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
}

.qr-card {
    flex: 1;
    min-width: 200px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.qr-card h4 {
    margin: 0 0 15px 0;
    font-size: 18px;
}

.qr-card.khalti h4 { color: #5c2d91; }
.qr-card.esewa h4 { color: #60bb46; }

.qr-box {
    width: 160px;
    height: 160px;
    border: 2px solid #cbd5e1;
    border-radius: 10px;
    overflow: hidden;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
}

.qr-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

@media screen and (max-width: 992px) {
    .main-container { flex-direction: column; }
}

@media screen and (max-width: 768px) {
    .content { padding: 15px 10px; }
    .contact-card { padding: 20px; margin: 15px auto; }
    .contact-info { text-align: center; }
    .info-row { justify-content: center; font-size: 15px; }
    .qr-grid { flex-direction: column; align-items: center; }
    .qr-card { width: 100%; max-width: 300px; }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="contact-card">

            <!-- About Geo Learning Hub Section -->
            <div class="about-section">
                <h2>About Geo Learning Hub</h2>
                <p>
                    Geo Learning Hub is your dedicated platform for geographic education, spatial data training, 
                    and resource sharing. We empower students and professionals with cutting-edge tools, tutorials, 
                    and collaborative mapping environments to explore the world around us.
                </p>
            </div>

            <!-- Contact Person Details Section -->
            <div class="contact-info">
                <h3>Contact Person Details</h3>
                <div class="info-row">
                    <i class="fa fa-user" aria-hidden="true" style="color: #475569; width: 20px;"></i> 
                    <strong>Name:</strong> XXXXXXXX
                </div>
                <div class="info-row">
                    <i class="fa fa-envelope" aria-hidden="true" style="color: #475569; width: 20px;"></i> 
                    <strong>Email:</strong> XXXXXX
                </div>
                <div class="info-row">
                    <i class="fa fa-phone" aria-hidden="true" style="color: #475569; width: 20px;"></i> 
                    <strong>Number:</strong> +977 980XXXXXX
                </div>
            </div>

            <!-- Student Issue Submission Form Section -->
            <div class="query-section">
                <h3>Place Your Problem or Issue</h3>
                <p>Facing any problem? Let us know below.</p>

                <?php if(!empty($success_msg)): ?>
                    <div class="alert-success"><i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($success_msg); ?></div>
                <?php endif; ?>

                <?php if(!empty($error_msg)): ?>
                    <div class="alert-error"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_msg); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="query_name" class="form-control" required value="<?php echo htmlspecialchars($default_name); ?>" placeholder="Enter your name">
                    </div>

                    <div class="form-group">
                        <label>Problem / Issue Description</label>
                        <textarea name="query_message" class="form-control" required placeholder="Describe your issue here..."></textarea>
                    </div>

                    <button type="submit" name="submit_query" class="submit-btn">
                        <i class="fa fa-paper-plane"></i> Submit Issue
                    </button>
                </form>
            </div>

            <!-- Payment QR Section Placed at Last -->
            <h3 class="qr-section-title">Payment Options</h3>
            <div class="qr-grid">
                <div class="qr-card khalti">
                    <h4>Khalti QR</h4>
                    <div class="qr-box" title="Khalti Payment QR">
                        <img src="../assets/images/qr.jpeg" alt="Khalti Payment QR Code">
                    </div>
                </div>
                <div class="qr-card esewa">
                    <h4>eSewa QR</h4>
                    <div class="qr-box" title="eSewa Payment QR">
                        <img src="../assets/images/qr.jpeg" alt="eSewa Payment QR Code">
                    </div>
                </div>
            </div>

        </div> 
    </div> 
</div> 

<?php include("../includes/footer.php"); ?>