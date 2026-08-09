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
   SAVE MCQ QUESTION
   POST → REDIRECT → GET
========================= */
if(isset($_POST['save_mcq'])){

    $question = $_POST['question'];

    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];

    $correct = $_POST['correct'];
    $feedback = $_POST['feedback'];

    if(empty($question) || empty($a) || empty($b) || empty($c) || empty($d) || empty($correct)){
        header("Location: add_mcq_question.php?msg=error");
        exit;
    } else {
        $sql = "INSERT INTO mcq_questions
        (question, option_a, option_b, option_c, option_d, correct_option, feedback)
        VALUES
        ('$question','$a','$b','$c','$d','$correct','$feedback')";

        if(mysqli_query($conn,$sql)){
            header("Location: add_mcq_question.php?msg=success");
            exit;
        } else {
            header("Location: add_mcq_question.php?msg=error");
            exit;
        }
    }
}

include("../includes/header.php");
?>

<style>
/* REMOVE DEFAULT SPACING & PREVENT HORIZONTAL FLOW */
body, html {
    margin: 0;
    padding: 0;
    max-width: 100%;
    overflow-x: hidden;
}

/* MAIN LAYOUT */
.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    padding-top: 70px; /* SAME HEIGHT AS HEADER */
    margin: 0;
    box-sizing: border-box;
}

/* CONTENT AREA */
.content {
    flex: 1;
    padding: 10px 20px 20px 20px;
    margin: 0;
    min-width: 0; /* Ensures internal long words don't widen the container layout */
    box-sizing: border-box;
}

/* FORM CARD */
.form-container {
    width: 100%;
    max-width: 900px; /* Fluid resizing replacement for absolute width constraints */
    background: white;
    padding: 35px;
    border-radius: 14px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.12);
    box-sizing: border-box;
    margin: 0 auto;
}

/* TITLE */
.form-container h2 {
    text-align: center;
    margin-top: 0;
    margin-bottom: 25px;
    color: #1e293b;
    font-size: 24px;
}

/* LABEL */
.form-container label {
    display: block;
    margin-top: 15px;
    margin-bottom: 6px;
    font-weight: 600;
    color: #334155;
}

/* INPUTS */
.form-container input,
.form-container textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 16px;
    background: #f8fafc;
    outline: none;
    transition: 0.3s;
    box-sizing: border-box;
}

/* INPUT FOCUS */
.form-container input:focus,
.form-container textarea:focus {
    border-color: #2563eb;
    background: white;
    box-shadow: 0px 0px 6px rgba(37,99,235,0.2);
}

/* TEXTAREA */
.form-container textarea {
    height: 80px;
    resize: none;
}

/* OPTION GRID */
.option-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

/* BUTTON */
.form-container button {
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

/* BUTTON HOVER */
.form-container button:hover {
    background: #15803d;
    transform: translateY(-2px);
}

/* TOAST OVERLAYS */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    padding: 14px 24px;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: 0.4s ease;
    opacity: 1;
}
.toast-success { background-color: #10b981; }
.toast-error { background-color: #ef4444; }

/* ── LAYOUT MEDIA BREAKPOINTS ── */
@media screen and (max-width: 768px) {
    .main-container {
        flex-direction: column; /* Shifts layout away from horizontal side-by-side mapping */
    }
    
    .content {
        padding: 15px 12px;
    }
    
    .form-container {
        padding: 25px 20px;
    }

    .form-container h2 {
        font-size: 20px;
        margin-bottom: 18px;
    }
    
    .option-row {
        grid-template-columns: 1fr; /* Stack options elements on top of each other */
        gap: 0;
    }
    
    .form-container input,
    .form-container textarea {
        font-size: 15px;
        padding: 10px;
    }

    .form-container button {
        font-size: 16px;
        padding: 12px;
        margin-top: 20px;
    }

    .toast {
        left: 20px; /* Centers toast container coordinates across small smartphone screens */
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
                    ✅ MCQ Saved Successfully
                </div>

            <?php elseif($_GET['msg'] == 'error'): ?>

                <div class="toast toast-error" id="toastMsg">
                    ❌ Failed to Save MCQ
                </div>

            <?php endif; ?>

            <script>
                setTimeout(function () {
                    let toast = document.getElementById('toastMsg');
                    if(toast){
                        toast.style.opacity = '0';
                        toast.style.transform = 'translateY(-20px)';
                    }
                }, 1000);

                setTimeout(function () {
                    window.history.replaceState({}, document.title, window.location.pathname);
                }, 1500);
            </script>

        <?php endif; ?>

        <div class="form-container">

            <h2>Add MCQ Question</h2>

            <form method="POST">
            
                <label>Question</label>
                <textarea name="question" placeholder="Enter Question" required></textarea>

                <div class="option-row">

                    <div>
                        <label>Option A</label>
                        <input type="text" name="a" required>
                    </div>

                    <div>
                        <label>Option B</label>
                        <input type="text" name="b" required>
                    </div>

                    <div>
                        <label>Option C</label>
                        <input type="text" name="c" required>
                    </div>

                    <div>
                        <label>Option D</label>
                        <input type="text" name="d" required>
                    </div>

                </div>

                <label>Correct Option (A/B/C/D)</label>
                <input type="text" name="correct" required>

                <label>Feedback</label>
                <textarea name="feedback" placeholder="Optional feedback"></textarea>

                <button type="submit" name="save_mcq">
                    Save MCQ Question
                </button>

            </form>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>