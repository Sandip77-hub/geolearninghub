<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

include("../includes/header.php");

/* =========================
   ACTIVE EXAM CHECK
========================= */
$activeExam = mysqli_query($conn, "
    SELECT *
    FROM active_theory_exam
    WHERE NOW() BETWEEN start_datetime AND end_datetime
    LIMIT 1
");

$has_active_exam = (mysqli_num_rows($activeExam) > 0);
$examData = $has_active_exam ? mysqli_fetch_assoc($activeExam) : null;
$set_id = $examData ? $examData['set_id'] : 0;

$qids = [];
$success = false;

if ($has_active_exam) {
    /* =========================
       SESSION CHECK
    ========================= */
    $sessionQuery = mysqli_query($conn, "
        SELECT *
        FROM theory_exam_sessions
        WHERE user_id='$user_id'
        LIMIT 1
    ");

    $has_session = (mysqli_num_rows($sessionQuery) > 0);
    $sessionData = $has_session ? mysqli_fetch_assoc($sessionQuery) : null;

    if ($has_session && !empty($sessionData['question_ids'])) {
        $qids = explode(",", $sessionData['question_ids']);
    }

    /* =========================
       LOAD FROM SET IF EMPTY
    ========================= */
    if (empty($qids)) {
        $res = mysqli_query($conn, "
            SELECT question_id
            FROM theory_set_questions
            WHERE set_id='$set_id'
        ");

        while ($row = mysqli_fetch_assoc($res)) {
            $qids[] = $row['question_id'];
        }

        $qids = array_filter($qids); // remove nulls

        if (!empty($qids)) {
            $qid_string = implode(",", $qids);
            mysqli_query($conn, "
                INSERT INTO theory_exam_sessions (user_id, question_ids, submitted)
                VALUES ('$user_id', '$qid_string', '0')
            ");
        }
    }
}

$qids = array_values(array_filter($qids));

/* =========================
   SUBMIT PDF LOGIC
========================= */
$is_submitted = (isset($sessionData['submitted']) && $sessionData['submitted'] == '1');

if (isset($_POST['submit_theory']) && !$is_submitted && !empty($qids)) {
    if (!empty($_FILES['answer_pdf']['name'])) {
        $fileName = "theory_" . $user_id . "_" . time() . "_" . basename($_FILES['answer_pdf']['name']);
        $path = "../uploads/theory_answers/";

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        if (move_uploaded_file($_FILES['answer_pdf']['tmp_name'], $path . $fileName)) {
            mysqli_query($conn, "
                UPDATE theory_exam_sessions
                SET answer_pdf='$fileName', submitted='1'
                WHERE user_id='$user_id'
            ");

            $check_result = mysqli_query($conn, "SELECT id FROM theory_results WHERE user_id='$user_id'");
            if(mysqli_num_rows($check_result) == 0) {
                mysqli_query($conn, "
                    INSERT INTO theory_results (user_id, total_marks, obtained_marks, status)
                    VALUES ('$user_id', 0, 0, 'Pending')
                ");
            }

            $success = true;
            $is_submitted = true;
        }
    }
}
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Hard safety block keeping components from shifting layout bounds */
}

/* ── ANTI-COPY INTELLECTUAL PROTECTION STYLES ── */
.secure-workspace {
    -webkit-user-select: none;  /* Safari */
    -moz-user-select: none;     /* Firefox */
    -ms-user-select: none;      /* IE10+/Edge */
    user-select: none;          /* Standard */
}

/* Hide workspace container completely if print/save commands are triggered */
@media print {
    body, .main-container, .secure-workspace {
        display: none !important;
    }
}

/* ── WORKSPACE STRUCTURAL FRAMEWORK ── */
.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    min-height: calc(100vh - 60px);
    box-sizing: border-box;
}

.content {
    flex: 1;
    padding: 30px;
    background-color: #f8fafc;
    min-width: 0; /* Safeguards parental dimensions from bursting on deep rendering levels */
    max-width: 100%;
    box-sizing: border-box;
}

.exam-box {
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
    box-sizing: border-box;
}

/* ── PROFESSIONAL SLATE EXAM BANNER ── */
.exam-title-box {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    color: white;
    padding: 24px 30px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    box-sizing: border-box;
}
.exam-title-box h2 { margin: 0; font-size: 24px; font-weight: 600; }
.exam-title-box p { margin: 6px 0 0 0; color: #cbd5e1; font-size: 14px; }

/* ── ALERT BOX TEMPLATE ── */
.alert-card {
    background: white;
    padding: 40px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border-top: 4px solid #ef4444;
    max-width: 600px;
    margin: 40px auto;
    box-sizing: border-box;
}
.alert-card .icon-wrap {
    width: 70px;
    height: 70px;
    background: #fef2f2;
    color: #ef4444;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin: 0 auto 20px auto;
}
.alert-card h3 { margin: 0 0 10px 0; color: #0f172a; font-size: 20px; }
.alert-card p { margin: 0; color: #64748b; font-size: 15px; line-height: 1.5; }

/* ── THEME ALIGNED QUESTION TILES ── */
.q-card {
    background: white;
    margin-bottom: 20px;
    padding: 25px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    box-sizing: border-box;
}
.q-text {
    font-size: 17px;
    color: #0f172a;
    font-weight: 600;
    display: flex;
    gap: 12px;
    line-height: 1.5;
}
.q-text div {
    word-wrap: break-word; /* Safeguards long custom titles from breaking boundaries */
}
.marks-tag {
    display: inline-block;
    margin-top: 12px;
    font-size: 13px;
    color: #64748b;
    background: #f1f5f9;
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
}

/* ── RESTRUCTURED FILE UPLOAD SYSTEM ── */
.upload-box {
    margin-top: 25px;
    padding: 25px;
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    background: white;
    transition: 0.2s;
    box-sizing: border-box;
}
.upload-box:focus-within { border-color: #2563eb; background: #f8fafc; }

.upload-label {
    font-weight: 600;
    display: block;
    margin-bottom: 12px;
    color: #1e293b;
    font-size: 15px;
    word-wrap: break-word;
}
.upload-row { 
    display: flex; 
    gap: 12px; 
    align-items: center; 
}

.upload-input {
    flex: 1;
    padding: 10px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #f8fafc;
    font-size: 14px;
    min-width: 0; /* Prevents input default size parameters from breaking layout rows */
}
.upload-input:disabled { background: #e2e8f0; cursor: not-allowed; }

/* ── ACTION BUTTON ELEMENTS ── */
.btn-upload {
    padding: 12px 24px;
    background-color: #10b981;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 15px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.2s;
    box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);
    white-space: nowrap;
    box-sizing: border-box;
}
.btn-upload:hover { background-color: #059669; }
.btn-upload:disabled { background-color: #94a3b8; cursor: not-allowed; box-shadow: none; }

/* ── TOAST NOTIFICATION ── */
.toast {
    position: fixed;
    top: 30px;
    right: 30px;
    background: #10b981;
    color: white;
    padding: 16px 25px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    z-index: 99999;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    animation: slideIn 0.4s ease forwards;
}

@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

/* ── LAYOUT SCREEN BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Collapses sidebar grid nicely on multi-tier mobile monitors */
    }
}

@media (max-width: 640px) {
    .content {
        padding: 20px 12px;
    }
    .exam-title-box {
        padding: 20px 18px;
    }
    .exam-title-box h2 {
        font-size: 20px;
    }
    .upload-box {
        padding: 18px;
    }
    .upload-row {
        flex-direction: column;
        align-items: stretch;
    }
    .upload-input {
        width: 100%;
    }
    .btn-upload {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="main-container secure-workspace">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="exam-box">

            <?php if ($success): ?>
                <div class="toast" id="toastMsg">
                    <i class="fa fa-check-circle" style="font-size: 18px;"></i> Answer Script Uploaded Successfully!
                </div>
                <script>
                    setTimeout(function () {
                        const toast = document.getElementById("toastMsg");
                        if (toast) {
                            toast.style.opacity = "0";
                            toast.style.transform = "translateY(-20px)";
                            setTimeout(() => toast.remove(), 400);
                        }
                    }, 3000);
                </script>
            <?php endif; ?>

            <?php if (!$has_active_exam): ?>
                <div class="alert-card">
                    <div class="icon-wrap"><i class="fa fa-calendar-times-o"></i></div>
                    <h3>No Active Theory Exam</h3>
                    <p>There are no descriptive theory examinations scheduled at this moment. Please check back later or review your active notifications board.</p>
                </div>

            <?php elseif (empty($qids)): ?>
                <div class="alert-card">
                    <div class="icon-wrap"><i class="fa fa-exclamation-triangle"></i></div>
                    <h3>Empty Question Pool</h3>
                    <p>No descriptive structural questions have been assigned to this exam set matrix yet. Please alert your system coordinators.</p>
                </div>

            <?php else: ?>
                
                <div class="exam-title-box">
                    <h2>Theory Examination Workspace</h2>
                    <p><i class="fa fa-file-text-o"></i> Read the questions carefully and upload your response sheets in a single combined PDF format.</p>
                </div>

                <?php
                $idList = implode(",", array_map('intval', $qids));
                $questions = mysqli_query($conn, "SELECT * FROM theory_questions WHERE id IN ($idList)");
                
                $i = 1;
                while ($row = mysqli_fetch_assoc($questions)) {
                ?>
                    <div class="q-card">
                        <div class="q-text">
                            <span><b><?= $i; ?>.</b></span>
                            <div><?= htmlspecialchars($row['question']); ?></div>
                        </div>
                        <div class="marks-tag">
                            <i class="fa fa-bookmark-o"></i> Weight: <strong><?= (int)$row['marks']; ?> Marks</strong>
                        </div>
                    </div>
                <?php 
                    $i++; 
                } 
                ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="upload-box" style="<?php if($is_submitted) echo 'border-color: #a7f3d0; background: #f0fdf4;'; ?>">
                        
                        <label class="upload-label">
                            <?php if($is_submitted): ?>
                                <span style="color: #065f46;"><i class="fa fa-check-circle"></i> Submission Completed Successfully</span>
                            <?php else: ?>
                                <i class="fa fa-cloud-upload" style="color: #2563eb; margin-right: 4px;"></i> Upload Answer Sheets (PDF Format Only)
                            <?php endif; ?>
                        </label>

                        <div class="upload-row">
                            <input
                                type="file"
                                name="answer_pdf"
                                accept=".pdf"
                                class="upload-input"
                                id="theoryFileInput"
                                <?php echo $is_submitted ? "disabled" : "required"; ?>
                            >

                            <button type="submit" 
                                    name="submit_theory" 
                                    class="btn-upload" 
                                    id="theorySubmitBtn"
                                    <?php if($is_submitted) echo "disabled"; ?>
                                    style="<?php if($is_submitted) echo 'background: #94a3b8;'; ?>"
                            >
                                <i class="fa fa-paper-plane"></i> <?= $is_submitted ? "Uploaded" : "Submit Test" ?>
                            </button>
                        </div>
                    </div>
                </form>

            <?php endif; ?>
        </div>
    </div>

</div>

<script>
/* ── CLIENT SIDE DESKTOP INTEGRITY PROTECTION LAYER ── */
(function() {
    // 1. Block Context Right-Click menu interaction
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    });

    // 2. Disable system shortcuts (Copy, Cut, View Source, Save Page options)
    document.addEventListener('keydown', function(e) {
        // Blocks Ctrl+C, Ctrl+X, Ctrl+U, Ctrl+S commands
        if (e.ctrlKey && (e.keyCode === 67 || e.keyCode === 88 || e.keyCode === 85 || e.keyCode === 83)) {
            e.preventDefault();
            return false;
        }
        // Blocks Command key combinations on macOS machines
        if (e.metaKey && (e.keyCode === 67 || e.keyCode === 88 || e.keyCode === 83)) {
            e.preventDefault();
            return false;
        }
        // Blocks F12 System Inspector tools panel activation
        if (e.keyCode === 123) {
            e.preventDefault();
            return false;
        }
    });

    // 3. Destroys active clipboard variables when switching browser window focus context
    window.addEventListener('blur', function() {
        navigator.clipboard.writeText('Security Warning: Active evaluation tracking system triggered. Document copy action disabled.');
    });
})();
</script>

<?php include("../includes/footer.php"); ?>