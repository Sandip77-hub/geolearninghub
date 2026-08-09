<?php
session_start();
include("../includes/db.php");
include("../includes/header.php");

$showToast = false;
$set_id = intval($_GET['id'] ?? 0);

// Fetch the set details
$set_query = mysqli_query($conn, "SELECT * FROM mcq_question_sets WHERE id = '$set_id'");
$set = mysqli_fetch_assoc($set_query);

if (!$set) {
    die("Question set not found.");
}

/* =========================
   UPDATE MCQ SET PROCESS
========================= */
if (isset($_POST['update_questions'])) {
    $set_name = mysqli_real_escape_string($conn, $_POST['set_name']);
    
    // Update the set name
    mysqli_query($conn, "UPDATE mcq_question_sets SET set_name = '$set_name' WHERE id = '$set_id'");
    
    // Clear old question relations for this set
    mysqli_query($conn, "DELETE FROM mcq_set_questions WHERE set_id = '$set_id'");
    
    // Insert new checked selections
    if (isset($_POST['questions'])) {
        foreach ($_POST['questions'] as $qid) {
            $qid = (int)$qid;
            mysqli_query($conn, "INSERT INTO mcq_set_questions (set_id, question_id) VALUES ('$set_id', '$qid')");
        }
    }
    
    // Redirect back to the list page with a success toast trigger
    header("Location: manage_sets.php?msg=set_updated");
    exit();
}

/* =========================
   GET CURRENTLY SAVED QIDs
========================= */
$saved_questions_query = mysqli_query($conn, "SELECT question_id FROM mcq_set_questions WHERE set_id = '$set_id'");
$saved_qids = [];
while ($sq = mysqli_fetch_assoc($saved_questions_query)) {
    $saved_qids[] = $sq['question_id'];
}

/* =========================
   LOAD ALL QUESTIONS
========================= */
$all_questions = mysqli_query($conn, "SELECT * FROM mcq_questions ORDER BY id ASC");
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
    min-height: calc(100vh - 60px);
    background-color: #f1f5f9;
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
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.random-btn { background: #2563eb; }
.random-btn:hover { background: #1d4ed8; }

.save-btn { background: #16a34a; }
.save-btn:hover { background: #15803d; }

.back-btn { background: #64748b; margin-right: auto;}
.back-btn:hover { background: #475569; }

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

.question {
    text-align: left;
}

.options-block {
    display: block;
    margin-top: 8px;
    color: #475569;
    line-height: 1.5;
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

    .set-input, .btn {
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
}
</style>

<div class="main-container">

<?php include("../includes/sidebar.php"); ?>

<div class="content">

    <div class="page-box">

        <h2>Edit MCQ Question Set</h2>

        <form method="POST">

            <div class="top-buttons">
                <a href="manage_sets.php" class="btn back-btn">Back to Sets</a>
                
                <button type="button" class="btn random-btn" onclick="selectRandom50()">
                    Reselect Random 50 Questions
                </button>
                
                <input type="text" name="set_name" class="set-input" value="<?php echo htmlspecialchars($set['set_name']); ?>" placeholder="Enter Set Name" required>
                
                <button type="submit" name="update_questions" class="btn save-btn">
                    Save Changes
                </button>
                
                <span id="selected-counter" style="font-weight: bold; font-size: 14px; color: #1e293b; padding: 4px 10px; background: #e2e8f0; border-radius: 6px;">
                    0 questions selected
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
                    <?php while($row = mysqli_fetch_assoc($all_questions)){ 
                        $isChecked = in_array($row['id'], $saved_qids) ? "checked" : "";
                    ?>
                    <tr>
                        <td data-label="Select">
                            <input type="checkbox" class="question-checkbox" name="questions[]" value="<?php echo $row['id']; ?>" <?php echo $isChecked; ?> style="transform: scale(1.25); margin: 0;">
                        </td>
                        <td data-label="ID"><?php echo $row['id']; ?></td>
                        <td data-label="Question + Options" class="question">
                            <b style="color: #0f172a; font-size: 15px;"><?php echo htmlspecialchars($row['question']); ?></b>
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
    let checkedCount = document.querySelectorAll(".question-checkbox:checked").length;
    let counterSpan = document.getElementById("selected-counter");
    
    counterSpan.innerText = checkedCount + " question(s) selected";
    
    // Visual indicator: Turns green if precisely 50 are chosen, else subtle grey-blue
    if (checkedCount === 50) {
        counterSpan.style.background = "#dcfce7";
        counterSpan.style.color = "#16a34a";
    } else {
        counterSpan.style.background = "#e2e8f0";
        counterSpan.style.color = "#1e293b";
    }
}

function selectRandom50(){
    let boxes = document.querySelectorAll(".question-checkbox");
    boxes.forEach(box => {
        box.checked = false;
    });

    let arr = Array.from(boxes);
    arr.sort(() => {
        return Math.random() - 0.5;
    });

    let total = Math.min(50, arr.length);
    for(let i = 0; i < total; i++){
        arr[i].checked = true;
    }
    
    updateSelectedCount();
}

document.addEventListener("DOMContentLoaded", function() {
    let checkBoxes = document.querySelectorAll(".question-checkbox");
    checkBoxes.forEach(box => {
        box.addEventListener("change", updateSelectedCount);
    });
    
    updateSelectedCount();
});
</script>

<?php include("../includes/footer.php"); ?>