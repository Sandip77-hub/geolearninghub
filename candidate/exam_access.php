<?php
session_start();
include("../includes/db.php");

// Ensure the user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$type = $_GET['type'] ?? 'mcq';

// ==========================================
// ADMIN OVERRIDE CHECK
// ==========================================
// Adjust `$_SESSION['role'] === 'admin'` to match your exact session variable and value 
// (e.g., $_SESSION['is_admin'] == 1, $_SESSION['user_type'] == 'admin')


$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if ($is_admin) {
    if ($type == "mcq") {
        header("Location: mcq_exam.php");
    } else {
        header("Location: theory_exam.php");
    }
    exit;
}
// $allowed_roles = ['admin', 'student'];

// if (isset($_SESSION['role']) && in_array($_SESSION['role'], $allowed_roles)) {
//     if ($type == "mcq") {
//         header("Location: mcq_exam.php");
//     } else {
//         header("Location: theory_exam.php");
//     }
//     exit;
// }
// ==========================================
// PAYMENT VERIFICATION (For standard users)
// ==========================================
$check = mysqli_query($conn,"
    SELECT *
    FROM payment_verification
    WHERE user_id='$user_id'
    ORDER BY id DESC
    LIMIT 1
");

if(mysqli_num_rows($check) > 0){
    $row = mysqli_fetch_assoc($check);
    $payment_date = $row['submitted_at'];

    if($row['status'] == "Approved"){
        
        // AUTOMATION CRUX: Check if an exam was already taken after this payment was submitted
        if($type == "mcq"){
            $resultCheck = mysqli_query($conn, "
                SELECT id FROM mcq_results 
                WHERE user_id='$user_id' AND submitted_at >= '$payment_date' 
                LIMIT 1
            ");
        } else {
            $resultCheck = mysqli_query($conn, "
                SELECT id FROM theory_results 
                WHERE user_id='$user_id' AND created_at >= '$payment_date' 
                LIMIT 1
            ");
        }

        // If an exam has been taken, or the admin marked the cycle completed, force a new payment form entry
        if(mysqli_num_rows($resultCheck) > 0 || $row['cycle_completed'] == "1"){
            header("Location: payment_qr.php?type=".$type);
            exit;
        }

        // Otherwise, access is clean! Route them straight into their exam
        if($type == "mcq"){
            header("Location: mcq_exam.php");
        } else {
            header("Location: theory_exam.php");
        }
        exit;
    }

    if($row['status'] == "Pending"){
        $status = "Pending";
    }

    if($row['status'] == "Rejected"){
        $status = "Rejected";
    }

} else {
    // No payment record: Redirect to QR page first
    header("Location: payment_qr.php?type=" . urlencode($type));
    exit;
}
?>

<?php include("../includes/header.php"); ?>

<div class="main-container">
    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="status-box">
            <?php if(isset($status) && $status == "Pending"){ ?>
                <div class="status-icon pending">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <h2>Verification Pending</h2>
                <p>Your payment request is under review. Please wait for admin approval before starting your next exam.</p>
            <?php } ?>

            <?php if(isset($status) && $status == "Rejected"){ ?>
                <div class="status-icon rejected">
                    <i class="fas fa-circle-xmark"></i>
                </div>
                <h2>Verification Rejected</h2>
                <p>Your payment verification was rejected. Please contact the administrator or re-submit your form details.</p>
                <div style="margin-top: 20px;">
                    <a href="payment_form.php?type=<?php echo $type; ?>" style="background:#2563eb; color:white; padding:10px 20px; border-radius:6px; text-decoration:none;">Try Again</a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>

<style>
.status-box{
    width:700px;
    margin:50px auto;
    background:white;
    padding:40px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}
.status-icon{ font-size:70px; margin-bottom:20px; }
.status-icon.pending{ color:#f59e0b; }
.status-icon.rejected{ color:#ef4444; }
.status-box h2{ color:#1e293b; margin-bottom:15px; }
.status-box p{ color:#64748b; font-size:16px; line-height:1.6; }
</style>