<?php
session_start();

if($_SESSION['role'] != 'admin'){
    header("Location: ../candidate/dashboard.php");
    exit;
}
?>
<?php
include("../includes/db.php");

/* =========================
   SAVE THEORY QUESTION
   POST → REDIRECT → GET
========================= */
if(isset($_POST['save_theory'])){

    $question = $_POST['question'];
    $marks = $_POST['marks'];

    // VALIDATION
    if(empty($question) || empty($marks)){
        header("Location: add_theory_question.php?msg=error");
        exit;
    } else {
        $sql = "INSERT INTO theory_questions(question, marks)
                VALUES('$question','$marks')";

        if(mysqli_query($conn,$sql)){
            header("Location: add_theory_question.php?msg=success");
            exit;
        } else {
            header("Location: add_theory_question.php?msg=error");
            exit;
        }
    }
}

include("../includes/header.php");
?>

<style>
/* ── GLOBAL LAYOUT CORRECTIONS ── */
html, body {
    max-width: 100%;
    overflow-x: hidden;
}

.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

/* CENTER PAGE SLIGHTLY UP */
.content{
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 20px;
    min-height: 80vh;
    box-sizing: border-box;
    min-width: 0; /* Prevents flex-children overflow anomalies */
}

/* FORM CARD */
.form-container{
    width: 100%;
    max-width: 800px; /* Fluid scaling alternative to static 1000px */
    background: white;
    padding: 35px;
    border-radius: 14px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.12);
    box-sizing: border-box;
}

/* TITLE */
.form-container h2{
    text-align: center;
    margin-top: 0;
    margin-bottom: 25px;
    color: #1e293b;
    font-size: 24px;
}

/* LABEL */
.form-container label{
    display: block;
    margin-top: 18px;
    margin-bottom: 6px;
    font-weight: 600;
    color: #334155;
}

/* INPUTS */
.form-container input,
.form-container textarea{
    width: 100%;
    padding: 14px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 16px;
    background: #f8fafc;
    outline: none;
    transition: 0.3s;
    box-sizing: border-box;
}

/* FOCUS EFFECT */
.form-container input:focus,
.form-container textarea:focus{
    border-color: #2563eb;
    background: white;
    box-shadow: 0px 0px 6px rgba(37,99,235,0.2);
}

/* TEXTAREA */
.form-container textarea{
    height: 150px;
    resize: none;
}

/* BUTTON */
.form-container button{
    width: 100%;
    margin-top: 25px;
    padding: 14px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    box-sizing: border-box;
}

.form-container button:hover{
    background: #15803d;
    transform: translateY(-2px);
}

/* TOAST ANIMATION & RE-POSITIONING */
.toast{
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    padding: 14px 24px;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    opacity: 1;
}
.toast-success { background-color: #10b981; }
.toast-error { background-color: #ef4444; }

/* ── RESPONSIVE MEDIA BREAKPOINTS ── */
@media screen and (max-width: 768px) {
    .main-container {
        flex-direction: column; /* Shifts layout away from horizontal row mapping */
    }
    
    .content {
        padding: 20px 12px;
    }
    
    .form-container {
        padding: 25px 20px;
    }
    
    .form-container h2 {
        font-size: 20px;
        margin-bottom: 18px;
    }
    
    .form-container input,
    .form-container textarea {
        padding: 12px;
        font-size: 15px;
    }
    
    .form-container button {
        padding: 12px;
        font-size: 16px;
        margin-top: 20px;
    }
    
    .toast {
        left: 20px; /* Centers toast boundaries horizontally across view screens */
        text-align: center;
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">

        <?php if(isset($_GET['msg'])): ?>

            <?php if($_GET['msg'] == 'success'): ?>

                <div class="toast toast-success" id="toastMsg">
                    ✅ Successfully Saved
                </div>

            <?php elseif($_GET['msg'] == 'error'): ?>

                <div class="toast toast-error" id="toastMsg">
                    ❌ Failed to Save Question
                </div>

            <?php endif; ?>

            <script>
                // Hide toast cleanly after 1 second
                setTimeout(function () {
                    let toast = document.getElementById('toastMsg');
                    if(toast){
                        toast.style.opacity = '0';
                        toast.style.transform = 'translateY(-20px)';
                    }
                }, 1000);

                // Clean URL params from history timeline
                setTimeout(function () {
                    window.history.replaceState({}, document.title, window.location.pathname);
                }, 1500);
            </script>

        <?php endif; ?>

        <div class="form-container">

            <h2>Add Theory Question</h2>

            <form method="POST">

                <label>Question</label>
                <textarea name="question" placeholder="Enter Question" required></textarea>

                <label>Marks</label>
                <input type="number" name="marks" placeholder="Enter Marks" required>

                <button type="submit" name="save_theory">
                    Save Question
                </button>

            </form>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>