<?php
session_start();
include("../includes/db.php");

/* =========================
   LOGIN CHECK
========================= */
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

include("../includes/header.php");

/* =========================
   ACTIVE EXAM CHECK
========================= */
$activeExam = mysqli_query($conn,"
    SELECT *
    FROM active_mcq_exam
    WHERE NOW() BETWEEN start_datetime AND end_datetime
    LIMIT 1
");

$has_active_exam = (mysqli_num_rows($activeExam) > 0);
$examData = $has_active_exam ? mysqli_fetch_assoc($activeExam) : null;
$set_id = $examData ? (int)$examData['set_id'] : 0;

$qids = [];
$questionsArray = [];

if ($has_active_exam) {
    /* =========================
        LOAD OR SESSION QUESTIONS
    ========================= */
    $sessionQuery = mysqli_query($conn,"
        SELECT question_ids 
        FROM exam_sessions 
        WHERE user_id='$user_id' 
        AND submitted='0' 
        ORDER BY id DESC 
        LIMIT 1
    ");

    if(mysqli_num_rows($sessionQuery) > 0){
        $row = mysqli_fetch_assoc($sessionQuery);
        if(!empty($row['question_ids'])){
            $qids = array_map('intval', explode(",", $row['question_ids']));
        }
    } else {
        $res = mysqli_query($conn,"
            SELECT id 
            FROM mcq_questions 
            WHERE set_id = '$set_id'
            ORDER BY RAND() 
            LIMIT 50
        ");
        
        if(mysqli_num_rows($res) == 0) {
            $res = mysqli_query($conn,"SELECT id FROM mcq_questions ORDER BY RAND() LIMIT 50");
        }

        while($r = mysqli_fetch_assoc($res)){
            $qids[] = (int)$r['id'];   
        }

        $qids = array_values(array_unique(array_filter($qids)));

        if(!empty($qids)){
            $idListSave = implode(",", $qids);
            mysqli_query($conn, "
                INSERT INTO exam_sessions (user_id, question_ids, submitted) 
                VALUES ('$user_id', '$idListSave', '0')
            ");
        }
    }

    if(!empty($qids)){
        /* =========================
            FETCH QUESTIONS
        ========================= */
        $idList = implode(",", $qids);
        $questions = mysqli_query($conn,"SELECT * FROM mcq_questions WHERE id IN ($idList)");
        while($row = mysqli_fetch_assoc($questions)) {
            $questionsArray[$row['id']] = $row;
        }
    }
}

/* =========================
   ANSWERS & STATE INITIALIZATION
========================= */
$answers = $_SESSION['answers'] ?? [];
$score = $_SESSION['score'] ?? null;
$is_submitted = isset($_SESSION['exam_submitted']) && $_SESSION['exam_submitted'] === true;

/* =========================
   SUBMIT EXAM
========================= */
if(isset($_POST['submit_exam']) && !$is_submitted && !empty($qids)){

    $answers = $_POST['ans'] ?? [];
    $_SESSION['answers'] = $answers;
    $score = 0;

    // foreach($qids as $qid){
    //     if(isset($questionsArray[$qid])) {
    //         $correct_opt = $questionsArray[$qid]['correct_option'];
    //         if(isset($answers[$qid]) && $answers[$qid] == $correct_opt){
    //             $score++;
    //         }
    //     }
    // }

    foreach($qids as $qid){
    if(isset($questionsArray[$qid])) {
        $correct_opt = strtoupper(trim($questionsArray[$qid]['correct_option']));
        
        if(isset($answers[$qid]) && strtoupper(trim($answers[$qid])) === $correct_opt){
            $score++;
        }
    }
}

    $_SESSION['score'] = $score;
    $_SESSION['exam_submitted'] = true;
    $is_submitted = true;

    mysqli_query($conn,"
        INSERT INTO mcq_results(user_id,total_questions,score,submitted_at,expiry_date)
        VALUES('$user_id','".count($qids)."','$score',NOW(),DATE_ADD(NOW(), INTERVAL 3 DAY))
    ");

    mysqli_query($conn,"
        UPDATE exam_sessions
        SET submitted='1'
        WHERE user_id='$user_id'
    ");
}

/* =========================
   FEEDBACK RELEASE TIME GATE (Nepal Time, always 9:00 PM / 21:00)
========================= */
$nepaliTz         = new DateTimeZone('Asia/Kathmandu');
$nowNepal         = new DateTime('now', $nepaliTz);
$feedbackUnlockAt = new DateTime('today 21:00:00', $nepaliTz);

$feedbackUnlocked        = $nowNepal >= $feedbackUnlockAt;
$feedbackUnlockTimestampMs = $feedbackUnlockAt->getTimestamp() * 1000;
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND PLAIN BACKDROP MASKING ── */
html, body {
    max-width: 100%;
    overflow-x: hidden;
}

/* ── ANTI-COPY INTELLECTUAL PROTECTION STYLES ── */
.secure-workspace {
    -webkit-user-select: none;  /* Safari */
    -moz-user-select: none;     /* Firefox */
    -ms-user-select: none;      /* IE10+/Edge */
    user-select: none;          /* Standard */
}

@media print {
    body, .main-container, .secure-workspace {
        display: none !important;
    }
}

/* ── LAYOUT STRUCTURAL HARDENING ── */
.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    height: calc(100vh - 60px);
    overflow: hidden;
    box-sizing: border-box;
}

.content {
    flex: 1;
    padding: 30px;
    background-color: #f8fafc;
    height: 100%;
    min-width: 0;
    box-sizing: border-box;
}

.exam-box {
    width: 100%;
    max-width: 1240px;
    margin: 0 auto;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}

.exam-header-sticky-block {
    flex-shrink: 0;
    box-sizing: border-box;
}

.exam-title-box {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    color: white;
    padding: 24px 30px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-sizing: border-box;
}
.exam-title-box h2 { margin: 0; font-size: 24px; font-weight: 600; }
.exam-title-box p { margin: 6px 0 0 0; color: #cbd5e1; font-size: 14px; }

.header-action-side {
    display: flex;
    align-items: center;
    gap: 15px;
}

.timer-container {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    padding: 10px 18px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    font-family: 'Courier New', Courier, monospace;
}
.timer-container i {
    font-size: 18px;
    animation: pulse 2s infinite ease-in-out;
}
.timer-text {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: 1px;
}
.timer-urgent {
    background: #ef4444 !important;
    border-color: #f87171 !important;
    animation: shake 0.5s infinite alternate;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
@keyframes shake {
    0% { transform: scale(1); }
    100% { transform: scale(1.03); }
}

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

.top-bar {
    background: white;
    padding: 16px 25px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #e2e8f0;
    box-sizing: border-box;
    gap: 15px;
}

.btn-submit {
    background-color: #10b981;
    color: white;
    border: none;
    padding: 12px 30px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 8px;
    transition: 0.2s;
    box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);
    box-sizing: border-box;
}
.btn-submit:hover { background-color: #059669; }
.btn-submit:disabled { background-color: #94a3b8; cursor: not-allowed; box-shadow: none; }

.btn-submit-header {
    padding: 10px 20px;
    font-size: 14px;
    box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);
    white-space: nowrap;
}

.btn-top-nav {
    padding: 10px 20px;
    margin-right: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.2s;
    box-sizing: border-box;
}
.btn-feedback { background-color: #3b82f6; color: white; }
.btn-feedback:hover { background-color: #2563eb; }
.btn-feedback:disabled { background-color: #94a3b8; cursor: not-allowed; }
.btn-back { background-color: #64748b; color: white; }
.btn-back:hover { background-color: #475569; }

/* ── DUAL COLUMN FLEX VIEWPORT LAYOUT ── */
.exam-split-wrapper {
    display: flex;
    flex: 1;
    gap: 20px;
    min-height: 0;
    overflow: hidden;
}

/* ── ISOLATED SCROLL LAYER FOR QUESTIONS ── */
.questions-scroll-viewport {
    flex: 1;
    overflow-y: auto;
    padding-right: 8px;
    padding-bottom: 40px;
    box-sizing: border-box;
    scroll-behavior: smooth;
}

.questions-scroll-viewport::-webkit-scrollbar {
    width: 6px;
}
.questions-scroll-viewport::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}
.questions-scroll-viewport::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
.questions-scroll-viewport::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* ── COMPACT CIRCULAR QUESTION PALETTE SIDEBAR ── */
.q-palette-container {
    width: 250px;
    flex-shrink: 0;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 15px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    box-sizing: border-box;
    height: 100%;
}

.q-palette-header {
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 8px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.q-palette-header h4 {
    margin: 0;
    font-size: 14px;
    color: #0f172a;
    font-weight: 600;
}

.q-status-summary {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #64748b;
    margin-bottom: 10px;
    background: #f8fafc;
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
}
.q-status-summary strong {
    color: #0f172a;
}

.q-palette-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(28px, 1fr));
    gap: 5px;
    overflow-y: hidden;
    align-content: start;
    flex: 1;
}

.q-nav-btn {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-weight: 600;
    font-size: 11px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    user-select: none;
    padding: 0;
    box-sizing: border-box;
}
.q-nav-btn:hover {
    background: #e2e8f0;
    border-color: #94a3b8;
    transform: scale(1.08);
}
.q-nav-btn.attempted {
    background: #10b981 !important;
    border-color: #059669 !important;
    color: white !important;
}

.q-palette-legend {
    margin-top: 10px;
    padding-top: 8px;
    border-top: 1px solid #f1f5f9;
    display: flex;
    gap: 12px;
    font-size: 11px;
    color: #64748b;
}
.legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
}
.legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}
.legend-dot.unattempted { background: #f1f5f9; border: 1px solid #cbd5e1; }
.legend-dot.attempted { background: #10b981; }

.toggle-palette-btn {
    display: none;
    width: 100%;
    padding: 10px;
    background: #334155;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    margin-bottom: 15px;
    cursor: pointer;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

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
    gap: 10px;
}
.q-text div {
    word-wrap: break-word;
}

.option-container {
    margin-top: 15px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.option-label {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    font-size: 15px;
    color: #334155;
    transition: 0.2s;
    background: #f8fafc;
    box-sizing: border-box;
}
.option-label:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}

.option-label input[type="radio"] {
    margin-right: 12px;
    width: 18px;
    height: 18px;
    accent-color: #2563eb;
    cursor: pointer;
    flex-shrink: 0;
}

.option-label span {
    word-wrap: break-word;
    overflow-wrap: break-word;
    min-width: 0;
}

.feedback-box {
    display: none;
    margin-top: 15px;
    padding: 15px;
    border-radius: 8px;
    font-size: 14px;
    line-height: 1.5;
    box-sizing: border-box;
    word-wrap: break-word;
}
.feedback-correct { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
.feedback-wrong { background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
.db-explanation {
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px dashed rgba(0,0,0,0.1);
    color: #475569;
}

/* ── CUSTOM SUBMISSION CONFIRMATION MODAL ── */
.custom-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 20px;
    box-sizing: border-box;
}

.custom-modal-overlay.active {
    display: flex;
}

.custom-modal-card {
    background: white;
    width: 100%;
    max-width: 440px;
    border-radius: 12px;
    padding: 28px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    text-align: center;
    box-sizing: border-box;
    animation: modalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes modalPop {
    from { opacity: 0; transform: scale(0.92); }
    to { opacity: 1; transform: scale(1); }
}

.custom-modal-icon {
    width: 60px;
    height: 60px;
    background: #ecfdf5;
    color: #10b981;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin: 0 auto 16px auto;
}

.custom-modal-title {
    margin: 0 0 10px 0;
    font-size: 20px;
    color: #0f172a;
    font-weight: 700;
}

.custom-modal-body {
    margin: 0 0 24px 0;
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
}

.custom-modal-actions {
    display: flex;
    gap: 12px;
}

.btn-modal-cancel {
    flex: 1;
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
    padding: 10px 16px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: 0.2s;
}
.btn-modal-cancel:hover {
    background: #e2e8f0;
    color: #1e293b;
}

.btn-modal-confirm {
    flex: 1;
    background: #10b981;
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: 0.2s;
    box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);
}
.btn-modal-confirm:hover {
    background: #059669;
}

/* ── LAYOUT SCREEN BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column;
        height: auto;
        overflow: visible;
    }
    .content {
        height: auto;
        overflow: visible;
    }
    .exam-split-wrapper {
        flex-direction: column-reverse;
        height: auto;
        overflow: visible;
    }
    .q-palette-container {
        width: 100%;
        height: auto;
        display: none;
    }
    .q-palette-container.active {
        display: flex;
    }
    .q-palette-grid {
        overflow-y: visible;
    }
    .toggle-palette-btn {
        display: flex;
    }
    .questions-scroll-viewport {
        overflow-y: visible;
        padding-right: 0;
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 20px 12px;
    }
    .exam-title-box {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
        padding: 20px;
    }
    .header-action-side {
        width: 100%;
        justify-content: space-between;
    }
    .top-bar {
        flex-direction: column;
        align-items: stretch;
        padding: 15px;
    }
    .top-bar div {
        display: flex;
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
    .btn-top-nav {
        margin-right: 0;
        width: 100%;
        justify-content: center;
    }
    .q-card {
        padding: 18px;
    }
    .q-text {
        font-size: 15px;
    }
    .option-label {
        font-size: 14px;
        padding: 10px 12px;
    }
    .btn-submit {
        width: 100%;
        justify-content: center;
        display: inline-flex;
    }
}

.secure-workspace.screenshot-blur {
    filter: blur(25px);
    transition: filter 0.05s ease-in;
    pointer-events: none;
}
</style>

<div class="main-container secure-workspace">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="exam-box">

            <?php if (!$has_active_exam): ?>
                <div class="alert-card">
                    <div class="icon-wrap"><i class="fa fa-calendar-times-o"></i></div>
                    <h3>No Active Examination</h3>
                    <p>There are no MCQ examinations scheduled at this moment. Please check back later.</p>
                </div>

            <?php elseif (empty($qids)): ?>
                <div class="alert-card">
                    <div class="icon-wrap"><i class="fa fa-exclamation-triangle"></i></div>
                    <h3>Empty Question</h3>
                    <p>No questions have been assigned or configured for this mock test group yet.</p>
                </div>

            <?php else: ?>
                
                <div class="exam-header-sticky-block">
                    <div class="exam-title-box">
                        <div>
                            <h2>MCQ Examination</h2>
                            <p><i class="fa fa-list"></i> Evaluation Active | Total Questions: <?php echo count($qids); ?></p>
                        </div>
                        
                        <div class="header-action-side">
                            <?php if(!$is_submitted): ?>
                                <div class="timer-container" id="examTimerContainer">
                                    <i class="fa fa-clock-o"></i>
                                    <span class="timer-text" id="countdownClock">45:00</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if($is_submitted): ?>
                    <div class="top-bar">
                        <div>
                            <button type="button" class="btn-top-nav btn-feedback" id="feedbackToggleBtn" onclick="toggleFeedback()" <?php if(!$feedbackUnlocked) echo "disabled"; ?> title="<?php echo $feedbackUnlocked ? 'View feedback and explanations' : 'Feedback unlocks at 9:00 PM (Nepal Time) once everyone has finished'; ?>">
                                <i class="fa fa-eye"></i> <span id="feedbackBtnLabel"><?php echo $feedbackUnlocked ? "Feedback & Explanation" : "Feedback Locked Until 9:00 PM"; ?></span>
                            </button>
                            <a href="dashboard.php" class="btn-top-nav btn-back">
                                <i class="fa fa-arrow-left"></i> Exit Workspace
                            </a>
                        </div>
                        <div>
                            <h3 style="margin:0; color:#10b981; font-size: 20px;">
                                Score: <strong><?php echo $score; ?> / <?php echo count($qids); ?></strong>
                            </h3>
                        </div>
                    </div>
                    <?php endif; ?>

                    <button type="button" class="toggle-palette-btn" onclick="togglePalette()">
                        <i class="fa fa-th"></i> Toggle Question Overview Map
                    </button>
                </div>

                <div class="exam-split-wrapper">
                    <div class="questions-scroll-viewport" id="questionsViewport">
                        <form method="POST" id="mcqExamForm">
                        <?php
                        $i = 1;
                        foreach($qids as $qid) {
                            if(!isset($questionsArray[$qid])) continue;
                            $row = $questionsArray[$qid];
                            $userAns = $answers[$qid] ?? null;
                            $correctAns = $row['correct_option'];
                            $dbFeedback = !empty($row['feedback']) ? trim($row['feedback']) : null;
                            ?>

                            <div class="q-card" id="q-card-<?php echo $i; ?>">
                                <div class="q-text">
                                    <span><?php echo $i; ?>.</span>
                                    <div><?php echo htmlspecialchars($row['question']); ?></div>
                                </div>

                                <div class="option-container">
                                <?php foreach(['A','B','C','D'] as $opt){ 
                                    $optionText = $row['option_'.strtolower($opt)];
                                    $isCorrectOption = ($opt === $correctAns);
                                    
                                    $styleRule = "";
                                    if ($is_submitted) {
                                        if ($isCorrectOption) {
                                            $styleRule = "background: #d1fae5; border-color: #34d399; color: #065f46; font-weight: 600;";
                                        } elseif ($userAns == $opt && !$isCorrectOption) {
                                            $styleRule = "background: #fee2e2; border-color: #f87171; color: #991b1b;";
                                        }
                                    }
                                    ?>

                                    <label class="option-label" style="<?php echo $styleRule; ?>">
                                        <input type="radio"
                                               name="ans[<?php echo $qid; ?>]"
                                               value="<?php echo $opt; ?>"
                                               data-qnum="<?php echo $i; ?>"
                                               class="q-radio-input"
                                               <?php if($userAns == $opt) echo "checked"; ?>
                                               <?php if($is_submitted) echo "disabled"; ?> 
                                        >
                                        <span><strong><?php echo $opt; ?>.</strong> <?php echo htmlspecialchars($optionText); ?></span>
                                    </label>

                                <?php } ?>
                                </div>

                                <?php if($is_submitted): ?>
                                    <?php if($userAns == $correctAns): ?>
                                        <div class="feedback-box feedback-correct">
                                            <i class="fa fa-check-circle"></i> <strong>Correct!</strong> You selected Option <?php echo $userAns; ?>.
                                            <?php if($dbFeedback): ?>
                                                <div class="db-explanation"><strong>Rationale:</strong> <?php echo htmlspecialchars($dbFeedback); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="feedback-box feedback-wrong">
                                            <i class="fa fa-times-circle"></i> <strong>Incorrect.</strong> 
                                            Your choice: <code><?php echo $userAns ? 'Option '.$userAns : 'Skipped'; ?></code> | 
                                            Correct Reference: <span style="text-decoration: underline; font-weight: bold;">Option <?php echo $correctAns; ?></span>
                                            <?php if($dbFeedback): ?>
                                                <div class="db-explanation"><strong>Rationale:</strong> <?php echo htmlspecialchars($dbFeedback); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                        <?php $i++; } ?>

                        <button type="button" 
                                id="headerSubmitExamBtn" 
                                class="btn-submit btn-submit-header" 
                                onclick="openConfirmModal()"
                                <?php if($is_submitted) echo "disabled"; ?>>
                            <i class="fa fa-paper-plane"></i> Submit Exam
                        </button>

                        <input type="hidden" name="submit_exam" value="1">
                        <div style="margin-top: 30px; margin-bottom: 5px;">
                            <button type="button" 
                                    id="submitExamBtn"
                                    class="btn-submit" 
                                    onclick="openConfirmModal()"
                                    <?php if($is_submitted) echo "disabled"; ?>>
                                <i class="fa fa-paper-plane"></i> <?php echo $is_submitted ? "Results Processed Successfully" : "Finalize & Submit Exam"; ?>
                            </button>
                        </div>
                        
                        </form>
                    </div>

                    <!-- Right Side Compact Circular Question Palette Container -->
                    <div class="q-palette-container" id="qPaletteContainer">
                        <div class="q-palette-header">
                            <h4><i class="fa fa-th-large"></i> Question Map</h4>
                        </div>

                        <div class="q-status-summary">
                            <span>Attempted: <strong id="attemptedCount">0</strong> / <?php echo count($qids); ?></span>
                        </div>

                        <div class="q-palette-grid">
                            <?php 
                            $qNum = 1;
                            foreach($qids as $qid) {
                                $hasAttempted = isset($answers[$qid]) && $answers[$qid] !== '';
                                ?>
                                <button type="button" 
                                        class="q-nav-btn <?php echo $hasAttempted ? 'attempted' : ''; ?>" 
                                        id="q-nav-<?php echo $qNum; ?>" 
                                        onclick="scrollToQuestion(<?php echo $qNum; ?>)">
                                    <?php echo $qNum; ?>
                                </button>
                            <?php 
                                $qNum++;
                            } 
                            ?>
                        </div>

                        <div class="q-palette-legend">
                            <div class="legend-item">
                                <div class="legend-dot attempted"></div> Attempted
                            </div>
                            <div class="legend-item">
                                <div class="legend-dot unattempted"></div> Unattempted
                            </div>
                        </div>
                    </div>
                </div>

            <?php endif; ?>
        </div>
    </div>

</div>

<!-- CUSTOM CONFIRMATION MODAL -->
<div class="custom-modal-overlay" id="confirmModal">
    <div class="custom-modal-card">
        <div class="custom-modal-icon">
            <i class="fa fa-paper-plane"></i>
        </div>
        <h3 class="custom-modal-title">Submit Examination?</h3>
        <p class="custom-modal-body">
            Are you sure you want to finish and submit your answers? You cannot alter your responses once finalized.
        </p>
        <div class="custom-modal-actions">
            <button type="button" class="btn-modal-cancel" onclick="closeConfirmModal()">Cancel</button>
            <button type="button" class="btn-modal-confirm" onclick="confirmFormSubmission()">Confirm & Submit</button>
        </div>
    </div>
</div>

<script>
function toggleFeedback() {
    var feedbackBoxes = document.querySelectorAll('.feedback-box');
    feedbackBoxes.forEach(function(box) {
        if (box.style.display === "none" || box.style.display === "") {
            box.style.display = "block";
        } else {
            box.style.display = "none";
        }
    });
}

/* ── CUSTOM CONFIRMATION MODAL ENGINE ── */
function openConfirmModal() {
    const modal = document.getElementById('confirmModal');
    if (modal) modal.classList.add('active');
}

function closeConfirmModal() {
    const modal = document.getElementById('confirmModal');
    if (modal) modal.classList.remove('active');
}

function confirmFormSubmission() {
    const targetForm = document.getElementById('mcqExamForm');
    const bottomSubmitBtn = document.getElementById('submitExamBtn');
    const topSubmitBtn = document.getElementById('headerSubmitExamBtn');

    if (targetForm) {
        if(bottomSubmitBtn) bottomSubmitBtn.disabled = true;
        if(topSubmitBtn) topSubmitBtn.disabled = true;
        
        localStorage.removeItem('exam_end_timestamp');
        targetForm.submit();
    }
}

// Close modal if user clicks outside of the card area
document.addEventListener('click', function(e) {
    const modal = document.getElementById('confirmModal');
    if (e.target === modal) {
        closeConfirmModal();
    }
});

/* ── RIGHT-SIDE QUESTION PALETTE REALTIME ENGINE ── */
function scrollToQuestion(qNum) {
    const card = document.getElementById('q-card-' + qNum);
    const viewport = document.getElementById('questionsViewport');
    
    if (card && viewport) {
        if (window.innerWidth > 992) {
            const cardTop = card.offsetTop - viewport.offsetTop - 10;
            viewport.scrollTo({ top: cardTop, behavior: 'smooth' });
        } else {
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
}

function updateAttemptCount() {
    const radioInputs = document.querySelectorAll('.q-radio-input');
    const attemptedQuestions = new Set();

    radioInputs.forEach(radio => {
        if (radio.checked) {
            const qnum = radio.getAttribute('data-qnum');
            attemptedQuestions.add(qnum);
            const navBtn = document.getElementById('q-nav-' + qnum);
            if (navBtn) navBtn.classList.add('attempted');
        }
    });

    const countDisplay = document.getElementById('attemptedCount');
    if (countDisplay) {
        countDisplay.innerText = attemptedQuestions.size;
    }
}

function togglePalette() {
    const palette = document.getElementById('qPaletteContainer');
    if (palette) {
        palette.classList.toggle('active');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateAttemptCount();

    const radioInputs = document.querySelectorAll('.q-radio-input');
    radioInputs.forEach(radio => {
        radio.addEventListener('change', function() {
            updateAttemptCount();
        });
    });
});

/* ── 45-MINUTE PERSISTENT INTEGRATED ENGINE ── */
(function() {
    const isSubmitted = <?php echo $is_submitted ? 'true' : 'false'; ?>;
    if (isSubmitted) {
        localStorage.removeItem('exam_end_timestamp');
        return;
    }

    const durationLimitSeconds = 2700;
    let endTimestamp = localStorage.getItem('exam_end_timestamp');
    const currentTimestamp = Date.now();

    if (endTimestamp) {
        const remainingTestTime = Math.floor((endTimestamp - currentTimestamp) / 1000);
        if (remainingTestTime <= 0 || remainingTestTime > durationLimitSeconds) {
            localStorage.removeItem('exam_end_timestamp');
            endTimestamp = null;
        }
    }

    if (!endTimestamp) {
        endTimestamp = Date.now() + (durationLimitSeconds * 1000);
        localStorage.setItem('exam_end_timestamp', endTimestamp);
    }

    const clockDisplay = document.getElementById('countdownClock');
    const timerContainer = document.getElementById('examTimerContainer');
    const targetForm = document.getElementById('mcqExamForm');
    const masterSubmitBtn = document.getElementById('submitExamBtn');
    const headerSubmitBtn = document.getElementById('headerSubmitExamBtn');

    function updateCountdown() {
        const now = Date.now();
        const totalRemainingSeconds = Math.max(0, Math.floor((endTimestamp - now) / 1000));

        let displayMinutes = Math.floor(totalRemainingSeconds / 60);
        let displaySeconds = totalRemainingSeconds % 60;

        displayMinutes = displayMinutes < 10 ? "0" + displayMinutes : displayMinutes;
        displaySeconds = displaySeconds < 10 ? "0" + displaySeconds : displaySeconds;

        if (clockDisplay) {
            clockDisplay.innerText = `${displayMinutes}:${displaySeconds}`;
        }

        if (totalRemainingSeconds <= 300 && timerContainer) {
            timerContainer.classList.add('timer-urgent');
        }

        if (totalRemainingSeconds <= 0) {
            clearInterval(countdownInterval);
            
            localStorage.removeItem('exam_end_timestamp');
            
            if (targetForm) {
                if(masterSubmitBtn) masterSubmitBtn.disabled = true;
                if(headerSubmitBtn) headerSubmitBtn.disabled = true;
                targetForm.submit();
            }
        }
    }

    updateCountdown();
    const countdownInterval = setInterval(updateCountdown, 1000);

    if(targetForm) {
        targetForm.addEventListener('submit', function() {
            localStorage.removeItem('exam_end_timestamp');
        });
    }
})();

/* ── FEEDBACK BUTTON UNLOCK ENGINE ── */
(function() {
    const feedbackBtn = document.getElementById('feedbackToggleBtn');
    if (!feedbackBtn) return;

    const alreadyUnlocked = <?php echo $feedbackUnlocked ? 'true' : 'false'; ?>;
    if (alreadyUnlocked) return;

    const feedbackUnlockTimestampMs = <?php echo $feedbackUnlockTimestampMs; ?>;
    const feedbackBtnLabel = document.getElementById('feedbackBtnLabel');

    function checkFeedbackUnlock() {
        if (Date.now() >= feedbackUnlockTimestampMs) {
            feedbackBtn.disabled = false;
            feedbackBtn.title = "View feedback and explanations";
            if (feedbackBtnLabel) feedbackBtnLabel.innerText = "Feedback & Explanation";
            clearInterval(feedbackUnlockInterval);
        }
    }

    checkFeedbackUnlock();
    const feedbackUnlockInterval = setInterval(checkFeedbackUnlock, 1000);
})();

/* ── CLIENT SIDE HARD SECURITY LAYER ── */
(function() {
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    });

    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && (e.keyCode === 67 || e.keyCode === 88 || e.keyCode === 85 || e.keyCode === 83)) {
            e.preventDefault();
            return false;
        }
        if (e.metaKey && (e.keyCode === 67 || e.keyCode === 88 || e.keyCode === 83)) {
            e.preventDefault();
            return false;
        }
        if (e.keyCode === 123) {
            e.preventDefault();
            return false;
        }
    });

    window.addEventListener('blur', function() {
        navigator.clipboard.writeText('Security Warning: Active assessment monitoring active. Action Logged.');
    });
})();

/* ── FOCUS/VISIBILITY BLUR TRIGGER ── */
(function() {
    const workspace = document.querySelector('.secure-workspace');
    if (!workspace) return;

    function blurNow() {
        workspace.classList.add('screenshot-blur');
    }
    function unblurNow() {
        workspace.classList.remove('screenshot-blur');
    }

    window.addEventListener('blur', blurNow);
    window.addEventListener('focus', unblurNow);

    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            blurNow();
        } else {
            unblurNow();
        }
    });

    document.addEventListener('keyup', function(e) {
        if (e.key === 'PrintScreen' || e.keyCode === 44) {
            blurNow();
            setTimeout(unblurNow, 1500);
        }
    });
})();
</script>

<?php include("../includes/footer.php"); ?>