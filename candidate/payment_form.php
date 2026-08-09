<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$type = $_GET['type'] ?? 'mcq';
$showToast = false;

if(isset($_POST['submit'])){

    // Fixed: Standardized input names to map accurately to SQL execution targets below
    $full_name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction']);

    $photo = "";
    if(!empty($_FILES['screenshot']['name'])){
        $photo = time()."_".$_FILES['screenshot']['name'];
        move_uploaded_file(
            $_FILES['screenshot']['tmp_name'],
            "../uploads/payments/".$photo
        );
    }

    // Fixed: Query runs without throwing undefined PHP variable values
    mysqli_query($conn,"
        INSERT INTO payment_verification (
            user_id,
            full_name,
            phone,
            transaction_id,
            payment_photo,
            status,
            cycle_completed
        ) VALUES (
            '$user_id',
            '$full_name',
            '$phone',
            '$transaction_id',
            '$photo',
            'Pending',
            '0'
        )
    ");

    $showToast = true;
}
?>

<?php include("../includes/header.php"); ?>

<div class="main-container">
    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <?php if($showToast){ ?>
        <div id="toast" class="toast success-toast">
            <i class="fa-solid fa-circle-check"></i>
            Pending Verification. Please wait for admin approval.
        </div>
        <?php } ?>

        <div class="form-box">
            <h2>
                <i class="fa-solid fa-file-circle-check"></i>
                Exam Verification Form
            </h2>
            <p style="text-align: center; color: #64748b; margin-top: -15px; margin-bottom: 20px;">
                Please submit verification payment to request access for your next schedule.
            </p>

            <form method="POST" enctype="multipart/form-data">
                <label>Full Name</label>
                <input type="text" name="name" required>

                <label>Phone Number</label>
                <input type="text" name="phone" required>

                <label>Transaction ID</label>
                <input type="text" name="transaction" required>

                <label>Document Screenshot (Optional)</label>
                <input type="file" name="screenshot">

                <button type="submit" name="submit">
                    <i class="fa-solid fa-paper-plane"></i>
                    Submit Verification
                </button>
            </form>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>

<style>
.form-box{ width:700px; margin:20px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,.08); }
.form-box h2{ text-align:center; margin-bottom:25px; color:#1e293b; }
.form-box label{ display:block; margin-top:15px; margin-bottom:5px; font-weight:bold; }
.form-box input{ width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; box-sizing:border-box; }
.form-box button{ margin-top:20px; width:100%; padding:12px; border:none; background:#2563eb; color:white; border-radius:8px; cursor:pointer; font-size:15px; }
.form-box button:hover{ background:#1d4ed8; }

/* TOAST STYLING */
.toast{ position:fixed; top:90px; right:20px; min-width:350px; padding:15px 20px; border-radius:10px; color:white; font-weight:bold; z-index:9999; animation:slideIn .4s ease; }
.success-toast{ background:#16a34a; }
.toast i{ margin-right:8px; }
@keyframes slideIn{ from{ opacity:0; transform:translateX(100%); } to{ opacity:1; transform:translateX(0); } }
</style>

<?php if($showToast){ ?>
<script>
setTimeout(function(){
    window.location = "exam_access.php?type=<?php echo $type; ?>";
}, 2000);
</script>
<?php } ?>