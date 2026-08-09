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
        INSERT INTO theory_question_sets(set_name)
        VALUES('$set_name')
    ");

    $set_id = mysqli_insert_id($conn);

    if(isset($_POST['questions'])){
        foreach($_POST['questions'] as $qid){
            $qid = (int)$qid;
            mysqli_query($conn,"
                INSERT INTO theory_set_questions (set_id, question_id)
                VALUES ('$set_id', '$qid')
            ");
        }
    }

    // Set flag to trigger toast notification
    $showToast = true;
}

/* =========================
   LOAD QUESTIONS
========================= */
$questions = mysqli_query($conn,"
SELECT *
FROM theory_questions
ORDER BY id ASC
");
?>

<style>
/* ── GLOBAL LAYOUT & UTILITY OVERLAYS ── */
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
    min-width: 0; /* Fixes content expanding beyond screen borders */
    box-sizing: border-box;
}

.page-box {
    width: 100%;
    max-width: 1200px; /* Fluid scaling variant replacement for fixed 1200px */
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

/* LIVE COUNTER PILL */
.selection-counter-pill {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #1e293b;
    padding: 10px 16px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.selection-counter-pill .counter-badge {
    background: #2563eb;
    color: white;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 13px;
}
.selection-counter-pill.target-reached .counter-badge {
    background: #16a34a;
}

/* BUTTON CONTROLS */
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
    margin: 20px 0;
    align-items: center;
    flex-wrap: wrap; /* Allows components to slide downward if space is limited */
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

/* DATA TABLES MANAGEMENT */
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
}

.question {
    text-align: left;
}

/* SUCCESS TOAST INTERFACES */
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

/* ── LAYOUT RESPONSIVE BREAKPOINTS ── */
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
        align-items: stretch; /* Forces elements to span full container width */
        gap: 10px;
    }

    .set-input, .btn, .selection-counter-pill {
        width: 100% !important;
        text-align: center;
        justify-content: center;
    }

    /* CONVERT TABULAR RUNTIMES INTO ADAPTIVE CARDS */
    table, theme, tbody, th, td, tr {
        display: block;
    }

    th {
        display: none; /* Hide standard headers on screens without room */
    }

    tr {
        margin-bottom: 15px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px;
        background: #f8fafc;
    }

    td {
        text-align: right;
        padding: 8px 10px;
        border-bottom: 1px solid #edf2f7;
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    td:last-child {
        border-bottom: none;
    }

    /* Injects programmatic title tracking via mobile view pseudo elements */
    td::before {
        content: attr(data-label);
        font-weight: 700;
        text-align: left;
        color: #64748b;
        padding-right: 10px;
    }
    
    .question {
        text-align: right;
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
        <span>Theory Question Set Saved Successfully!</span>
    </div>
    <?php endif; ?>

    <div class="page-box">

        <h2>Select Theory Questions</h2>

        <div class="top-buttons">
            <button type="button" class="btn random-btn" onclick="selectRandom10()">
                Select Random 10 Questions
            </button>
            
            <!-- Live Question Counter Pill Display -->
    

            <input type="text" name="set_name" form="theoryForm" class="set-input" placeholder="Enter Set Name (Example: Set 1)" required>
            <button type="submit" form="theoryForm" name="save_questions" class="btn save-btn">
                Save Set
            </button>
             <div id="liveCounterPill" class="selection-counter-pill">
                Selected Questions: <span id="checkedCount" class="counter-badge">0</span> / 10
            </div>
        </div>

        <form method="POST" id="theoryForm">
            <table>
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Marks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($questions)){ ?>
                    <tr>
                        <td data-label="Select">
                            <input type="checkbox" class="question-checkbox" name="questions[]" value="<?php echo $row['id']; ?>" style="transform: scale(1.2); margin: 0;">
                        </td>
                        <td data-label="ID"><?php echo $row['id']; ?></td>
                        <td data-label="Question" class="question">
                            <?php echo htmlspecialchars($row['question']); ?>
                        </td>
                        <td data-label="Marks">
                            <?php echo htmlspecialchars($row['marks']); ?>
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
// Logic to calculate counter and automatically disable remaining boxes at 10 items
function updateLiveCounter() {
    let allBoxes = document.querySelectorAll(".question-checkbox");
    let checkedBoxes = document.querySelectorAll(".question-checkbox:checked");
    let checkedCount = checkedBoxes.length;
    
    let counterBadge = document.getElementById("checkedCount");
    let counterPill = document.getElementById("liveCounterPill");
    
    counterBadge.textContent = checkedCount;
    
    if(checkedCount >= 10) {
        counterPill.classList.add("target-reached");
        // Disable all unchecked boxes to block further selection manual entries
        allBoxes.forEach(box => {
            if(!box.checked) {
                box.disabled = true;
            }
        });
    } else {
        counterPill.classList.remove("target-reached");
        // Re-enable everything if total drops below 10
        allBoxes.forEach(box => {
            box.disabled = false;
        });
    }
}

// Bind live change event monitors directly to layout options
document.querySelectorAll(".question-checkbox").forEach(box => {
    box.addEventListener("change", updateLiveCounter);
});

function selectRandom10(){
    let boxes = document.querySelectorAll(".question-checkbox");
    
    // Reset selections and disable status first
    boxes.forEach(box => {
        box.checked = false;
        box.disabled = false;
    });

    let arr = Array.from(boxes);
    arr.sort(() => {
        return Math.random() - 0.5;
    });

    let total = Math.min(10, arr.length);
    for(let i = 0; i < total; i++){
        arr[i].checked = true;
    }
    
    // Recalculate states and trigger enforcement rule
    updateLiveCounter();
}

document.getElementById("theoryForm").addEventListener("submit", function(e){
    let checked = document.querySelectorAll(".question-checkbox:checked");

    if(checked.length !== 10){
        alert("Please select exactly 10 theory questions.");
        e.preventDefault();
    }
});

// Run calculation at initialization to support saved-state tracking
document.addEventListener("DOMContentLoaded", updateLiveCounter);

// Handles dismissing the popup smoothly after 2 seconds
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