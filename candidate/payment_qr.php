<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$type = $_GET['type'] ?? 'mcq';
?>

<?php include("../includes/header.php"); ?>

<div class="main-container">
    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="qr-container-box">
            <h2>
                <i class="fa-solid fa-qrcode"></i>
                Scan to Pay
            </h2>
            <p style="text-align: center; color: #64748b; margin-top: -5px; margin-bottom: 10px;">
                Scan either of the QR codes below to make your payment, then click proceed to submit your transaction details.
            </p>
            <div class="price-tag">
                <i class="fa-solid fa-ticket"></i> Fee: <strong>Rs. 50</strong> for Exam
            </div>

            <div class="qr-grid">
                <!-- Khalti QR Card -->
                <div class="qr-card khalti">
                    <h4>Khalti QR</h4>
                    <div class="qr-box">
                        <img src="../assets/images/qr.jpeg" alt="Khalti Payment QR">
                    </div>
                </div>

                <!-- eSewa QR Card -->
                <div class="qr-card esewa">
                    <h4>eSewa QR</h4>
                    <div class="qr-box">
                        <img src="../assets/images/qr.jpeg" alt="eSewa Payment QR">
                    </div>
                </div>
            </div>

            <!-- Proceed to Payment Form Button -->
            <div style="text-align: center; margin-top: 35px;">
                <a href="payment_form.php?type=<?php echo htmlspecialchars($type); ?>" class="proceed-btn">
                    <i class="fa-solid fa-arrow-right"></i> Proceed to Verification Form
                </a>
            </div>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>

<style>
.main-container { display: flex; min-height: calc(100vh - 60px); }
.content { flex: 1; padding: 20px; background-color: #f8fafc; }
.qr-container-box { width: 750px; margin: 30px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,.08); }
.qr-container-box h2 { text-align: center; margin-bottom: 15px; color: #1e293b; }

/* PRICE TAG STYLING */
.price-tag {
    text-align: center;
    background: #eff6ff;
    color: #1e40af;
    padding: 10px 15px;
    border-radius: 8px;
    font-size: 16px;
    margin-bottom: 30px;
    border: 1px solid #bfdbfe;
}
.price-tag i {
    margin-right: 6px;
}

/* QR SECTION STYLING */
.qr-grid { display: flex; gap: 30px; justify-content: center; flex-wrap: wrap; }
.qr-card { flex: 1; min-width: 240px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; align-items: center; text-align: center; }
.qr-card h4 { margin: 0 0 15px 0; font-size: 17px; }
.qr-card.khalti h4 { color: #5c2d91; }
.qr-card.esewa h4 { color: #60bb46; }
.qr-box { width: 220px; height: 220px; border: 2px solid #cbd5e1; border-radius: 10px; overflow: hidden; background: #fff; display: flex; align-items: center; justify-content: center; }
.qr-box img { width: 100%; height: 100%; object-fit: cover; }

/* PROCEED BUTTON STYLING */
.proceed-btn {
    display: inline-block;
    padding: 14px 28px;
    background: #2563eb;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 16px;
    font-weight: bold;
    transition: background 0.2s;
}
.proceed-btn:hover {
    background: #1d4ed8;
}
.proceed-btn i {
    margin-right: 8px;
}
</style>