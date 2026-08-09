<?php
session_start();
include("../includes/db.php");
include("../includes/header.php");

$showToast = false;

/* =========================
   SAVE SELECTED QUESTIONS
========================= */
if(isset($_POST['save_questions'])){

    $set_name = mysqli_real_escape_string($conn, $_POST['set_name']);

    mysqli_query($conn,"
        INSERT INTO mcq_question_sets(set_name)
        VALUES('$set_name')
    ");

    $set_id = mysqli_insert_id($conn);

    if(isset($_POST['questions'])){
        foreach($_POST['questions'] as $qid){
            $qid = (int)$qid;
            mysqli_query($conn,"
                INSERT INTO mcq_set_questions (set_id, question_id)
                VALUES ('$set_id', '$qid')
            ");
        }
    }

    // Set flag to trigger toast notification
    $showToast = true;
}

/* =========================
   LOAD QUESTIONS & EXCLUSIONS
========================= */
// 1. Fetch all question IDs that are already used in some set
$used_qids = [];
$used_query = mysqli_query($conn, "SELECT DISTINCT question_id FROM mcq_set_questions");
while($u_row = mysqli_fetch_assoc($used_query)) {
    $used_qids[] = (int)$u_row['question_id'];
}

// 2. Count total available questions in the database
$total_q_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM mcq_questions");
$total_q_row = mysqli_fetch_assoc($total_q_query);
$total_questions_count = (int)$total_q_row['total'];

// 3. Calculate remaining unused questions
$unused_questions_count = $total_questions_count - count($used_qids);

// 4. Determine if we should bypass the disabling logic
// If LESS THAN 50 questions remain unused, we enable EVERYTHING again.
$disable_used_questions = true;
if ($unused_questions_count < 50) {
    $disable_used_questions = false; 
}

// 5. Load all questions for the table
$questions = mysqli_query($conn,"
    SELECT *
    FROM mcq_questions
    ORDER BY id ASC
");
?>

<style>
/* ── GLOBAL RESPONSIVE RESET ── */
body, html {
    margin: 0;
    padding: 0;
    max-width: 100%;
    overflow-x: hidden;
}

.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

.content {
    flex: 1;
    padding: 20px;
    min-width: 0; 
    box-sizing: border-box;
}

.page-box {
    width: 100%;
    max-width: 1200px; 
    margin: 20px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
    box-sizing: border-box;
}

.tabs {
    margin-bottom: 20px;
}

.tabs a {
    display: inline-block;
    padding: 10px 15px;
    background: #1e293b;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    margin-right: 10px;
}

.active-tab {
    background: #2563eb !important;
}

/* INTERACTION BUTTON CONTROLS */
.btn {
    padding: 10px 15px;
    border: none;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
    transition: 0.2s ease;
    white-space: nowrap;
}

.random-btn { background: #2563eb; }
.random-btn:hover { background: #1d4ed8; }

.save-btn { background: #16a34a; }
.save-btn:hover { background: #15803d; }

.top-buttons {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    align-items: center;
    flex-wrap: wrap; 
}

.set-input {
    padding: 10px; 
    width: 250px; 
    border: 1px solid #cbd5e1; 
    border-radius: 6px;
    outline: none;
    font-size: 14px;
    background: #f8fafc;
    box-sizing: border-box;
}
.set-input:focus {
    border-color: #2563eb;
    background: white;
}

/* DATA TABLES CONFIGURATION */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background: #1e293b;
    color: white;
    padding: 12px;
    font-weight: 600;
    text-align: left;
}

td {
    padding: 12px;
    border-bottom: 1px solid #e2e8f0;
    color: #334155;
    vertical-align: top;
}

/* Disabled row styling */
tr.disabled-row {
    background: #f1f5f9;
    opacity: 0.65;
}

.question {
    text-align: left;
}

.options-block {
    display: block;
    margin-top: 8px;
    color: #475569;
    line-height: 1.5;
}

/* TOAST OVERLAYS */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    min-width: 280px;
    padding: 15px 20px;
    border-radius: 10px;
    color: white;
    font-weight: bold;
    z-index: 9999;
    background: #16a34a;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideIn 0.4s ease forwards;
    box-sizing: border-box;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(100%); }
    to { opacity: 1; transform: translateX(0); }
}

@keyframes fadeOut {
    from { opacity: 1; transform: translateX(0); }
    to { opacity: 0; transform: translateX(100%); }
}

/* ── LAYOUT RESPONSIVE MEDIA BREAKPOINTS ── */
@media screen and (max-width: 768px) {
    .main-container {
        flex-direction: column;
    }

    .content {
        padding: 10px;
    }

    .page-box {
        padding: 15px;
        margin: 10px auto;
    }

    .top-buttons {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }

    .set-input, .btn, #selected-counter {
        width: 100% !important;
        text-align: center;
    }

    table, thead, tbody, th, td, tr {
        display: block;
    }

    th {
        display: none; 
    }

    tr {
        margin-bottom: 20px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px;
        background: #f8fafc;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }

    td {
        text-align: left; 
        padding: 10px 6px;
        border-bottom: 1px dashed #e2e8f0;
        display: block;
        box-sizing: border-box;
    }

    td:last-child {
        border-bottom: none;
    }

    td::before {
        content: attr(data-label) ":";
        display: block;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        font-size: 11px;
        margin-bottom: 4px;
        letter-spacing: 0.5px;
    }
    
    td[data-label="Select"] {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    td[data-label="Select"]::before {
        margin-bottom: 0;
    }

    .toast {
        left: 20px;
        right: 20px;
        text-align: center;
        justify-content: center;
    }
}
</style>

<div class="main-container">

<?php include("../includes/sidebar.php"); ?>

<div class="content">

    <?php if($showToast): ?>
    <div id="success-toast" class="toast">
        <i class="fa-solid fa-circle-check"></i>
        <span>MCQ Question Set Saved Successfully!</span>
    </div>
    <?php endif; ?>

    <div class="page-box">

        <h2>Select MCQ Questions</h2>

        <!-- pool status indicator badge -->
        <div style="margin-bottom: 15px; font-size: 13px;">
            <?php if (!$disable_used_questions): ?>
                <span style="background: #fef3c7; color: #d97706; padding: 6px 12px; border-radius: 6px; font-weight: bold; display: inline-block;">
                    ⚠️ Pool Reset: Less than 50 unused questions remained. All questions have been re-enabled!
                </span>
            <?php else: ?>
                <span style="background: #e0f2fe; color: #0369a1; padding: 6px 12px; border-radius: 6px; font-weight: bold; display: inline-block;">
                    ℹ️ Pool Status: <?php echo $unused_questions_count; ?> unused questions left.
                </span>
            <?php endif; ?>
        </div>

        <form method="POST" id="mcqForm">

            <div class="top-buttons">
                <button type="button" class="btn random-btn" onclick="selectRandom50()">
                    Select Random 50 Questions
                </button>
                <input type="text" name="set_name" class="set-input" placeholder="Enter Set Name (Example: Set 1)" required>
                <button type="submit" name="save_questions" class="btn save-btn">
                    Save Selected Questions
                </button>
                <span id="selected-counter" style="font-weight: bold; font-size: 14px; color: #1e293b; padding: 10px 16px; background: #e2e8f0; border-radius: 6px;">
                    0 / 50 questions selected
                </span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>ID</th>
                        <th>Question + Options</th>
                        <th>Correct Answer</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while($row = mysqli_fetch_assoc($questions)){ 
                        $is_used = in_array((int)$row['id'], $used_qids);
                        // Disable if already used, UNLESS we bypassed due to pool running low
                        $should_disable = ($is_used && $disable_used_questions);
                    ?>
                    <tr class="<?php echo $should_disable ? 'disabled-row' : ''; ?>">
                        <td data-label="Select">
                            <input type="checkbox" 
                                   class="question-checkbox" 
                                   name="questions[]" 
                                   value="<?php echo $row['id']; ?>" 
                                   style="transform: scale(1.25); margin: 0;"
                                   <?php echo $should_disable ? 'disabled data-already-used="true"' : ''; ?>>
                        </td>
                        <td data-label="ID"><?php echo $row['id']; ?></td>
                        <td data-label="Question + Options" class="question">
                            <b style="color: #0f172a; font-size: 15px;">
                                <?php echo htmlspecialchars($row['question']); ?>
                                <?php if($should_disable): ?>
                                    <span style="color: #dc2626; font-size: 11px; margin-left: 10px; background: #fee2e2; padding: 2px 6px; border-radius: 4px;">Used in another set</span>
                                <?php endif; ?>
                            </b>
                            <span class="options-block">
                                A) <?php echo htmlspecialchars($row['option_a']); ?><br>
                                B) <?php echo htmlspecialchars($row['option_b']); ?><br>
                                C) <?php echo htmlspecialchars($row['option_c']); ?><br>
                                D) <?php echo htmlspecialchars($row['option_d']); ?>
                            </span>
                        </td>
                        <td data-label="Correct Answer">
                            <span style="color:#16a34a; font-weight:bold; background: #f0fdf4; padding: 4px 8px; border-radius: 4px; display: inline-block;">
                                <?php echo htmlspecialchars($row['correct_option']); ?>
                            </span>
                        </td>
                        <td data-label="Feedback">
                            <span style="font-style: italic; color: #64748b;">
                                <?php echo !empty($row['feedback']) ? htmlspecialchars($row['feedback']) : 'No feedback specified.'; ?>
                            </span>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

        </form>

    </div>

</div>

</div>

<script>
function updateSelectedCount() {
    // Select all checkboxes that are NOT permanently disabled due to being in another set
    let availableBoxes = document.querySelectorAll(".question-checkbox:not([data-already-used='true'])");
    let checkedBoxes = document.querySelectorAll(".question-checkbox:checked");
    let checkedCount = checkedBoxes.length;
    
    let counterLabel = document.getElementById("selected-counter");
    counterLabel.innerText = checkedCount + " / 50 question(s) selected";
    
    if(checkedCount >= 50) {
        counterLabel.style.background = "#dcfce7";
        counterLabel.style.color = "#16a34a";
        
        // Block further selections by disabling remaining unchecked available checkboxes
        availableBoxes.forEach(box => {
            if(!box.checked) {
                box.disabled = true;
            }
        });
    } else {
        counterLabel.style.background = "#e2e8f0";
        counterLabel.style.color = "#1e293b";
        
        // Re-enable available checkboxes if total falls below 50
        availableBoxes.forEach(box => {
            box.disabled = false;
        });
    }
}

function selectRandom50(){
    // Only grab boxes that aren't locked/pre-disabled
    let availableBoxes = document.querySelectorAll(".question-checkbox:not([data-already-used='true'])");
    
    // Safety check just in case pool restrictions are active and under 50
    if (availableBoxes.length < 50) {
        alert("There are only " + availableBoxes.length + " unused questions left. Please select them manually.");
        return;
    }

    // Clear previous selection states for available checkboxes
    availableBoxes.forEach(box => {
        box.checked = false;
        box.disabled = false;
    });

    let arr = Array.from(availableBoxes);
    arr.sort(() => Math.random() - 0.5);

    for(let i = 0; i < 50; i++){
        arr[i].checked = true;
    }
    
    updateSelectedCount();
}

// Intercept form submission
document.getElementById("mcqForm").addEventListener("submit", function(e) {
    let checkedCount = document.querySelectorAll(".question-checkbox:checked").length;
    if(checkedCount !== 50) {
        alert("Please select exactly 50 questions to create this exam set.");
        e.preventDefault();
    }
});

// Bind event listeners on page load
document.addEventListener("DOMContentLoaded", function() {
    let checkBoxes = document.querySelectorAll(".question-checkbox");
    checkBoxes.forEach(box => {
        box.addEventListener("change", updateSelectedCount);
    });
    
    updateSelectedCount();
});

// Toast handler
<?php if($showToast): ?>
setTimeout(function() {
    let toastElement = document.getElementById("success-toast");
    if(toastElement) {
        toastElement.style.animation = "fadeOut 0.4s ease forwards";
        setTimeout(function() {
            toastElement.remove();
        }, 400); 
    }
}, 2000);
<?php endif; ?>
</script>

<?php include("../includes/footer.php"); ?>