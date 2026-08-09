<?php
session_start();

// if($_SESSION['role'] != 'admin'){
//     header("Location: ../candidate/dashboard.php");
//     exit;
// }
?>
<?php
include("../includes/db.php");
?>

<?php include("../includes/header.php"); ?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Prevent horizontal body drift */
}

.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    min-height: calc(100vh - 60px);
    background-color: #f1f5f9;
    box-sizing: border-box;
}

.content {
    flex: 1;
    padding: 40px 20px;
    min-width: 0; /* Prevents flex children from breaking layouts */
    max-width: 100%;
    box-sizing: border-box;
}

/* ── FORM CONTAINER PANEL ── */
.notice-page {
    width: 100%;
    max-width: 700px;
    margin: 0 auto;
    box-sizing: border-box;
}

.notice-card {
    background: #ffffff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(15, 23, 42, 0.05);
    width: 100%;
    box-sizing: border-box;
}

.notice-card h2 {
    font-size: 24px;
    color: #0f172a;
    margin: 0 0 25px 0;
    font-weight: 700;
}

/* ── FORM INTERFACE FIELDS ── */
.notice-card form {
    display: flex;
    flex-direction: column;
    gap: 16px;
    width: 100%;
    box-sizing: border-box;
}

.notice-card label {
    font-size: 14px;
    color: #475569;
    font-weight: 600;
    margin-bottom: -10px; /* Snugs labels closer to inputs */
}

.notice-card input[type="text"],
.notice-card input[type="date"],
.notice-card textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    color: #334155;
    outline: none;
    background: #ffffff;
    box-sizing: border-box;
    transition: border-color 0.15s ease;
}

.notice-card input:focus,
.notice-card textarea:focus {
    border-color: #2563eb;
}

.notice-card textarea {
    min-height: 140px;
    resize: vertical; /* Blocks dangerous horizontal dragging */
}

/* ── ACTION BUTTON ── */
.notice-card button {
    padding: 14px 20px;
    background: #2563eb;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease;
    width: 100%;
    box-sizing: border-box;
    margin-top: 10px;
}

.notice-card button:hover {
    background: #1d4ed8;
}

/* ── TOAST MESSAGES ── */
.toast {
    position: fixed; 
    top: 90px; 
    right: 20px;
    background: #16a34a; 
    color: white;
    padding: 15px 20px; 
    border-radius: 8px;
    font-weight: bold; 
    z-index: 9999;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    animation: slideIn 0.4s ease forwards;
}

@keyframes slideIn {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* ── LAYOUT SCREEN BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Clean stack adjustment for tablet sidebar layouts */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 20px 12px;
    }
    .notice-card {
        padding: 25px 15px;
    }
    .notice-card h2 {
        font-size: 21px;
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">

        <div class="notice-page">

            <div class="notice-card">

                <h2>Add New Notice</h2>

                <form method="POST">

                    <label>From Date</label>
                    <input type="date" name="from_date" required>

                    <label>To Date</label>
                    <input type="date" name="to_date" required>

                    <label>Notice Title</label>
                    <input type="text" name="notice_title" required>

                    <label>Notice Description</label>
                    <textarea name="notice_description" required></textarea>

                    <button type="submit" name="save_notice">
                        Save Notice
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>

<?php
if(isset($_POST['save_notice'])){

    $title = $_POST['notice_title'];
    $description = $_POST['notice_description'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];

    $sql = "INSERT INTO notices 
    (notice_title, notice_description, from_date, to_date)
    VALUES 
    ('$title','$description','$from_date','$to_date')";

    if(mysqli_query($conn,$sql)){
?>
        <div class="toast toast-success">
            ✅ Notice Saved Successfully
        </div>

        <script>
            setTimeout(function(){
                window.location.href='/candidate/add_notices.php';
            },2000);
        </script>
<?php
    }else{
?>
        <div class="toast toast-error">
            ❌ Failed to Save Notice
        </div>
<?php
    }
}
?>