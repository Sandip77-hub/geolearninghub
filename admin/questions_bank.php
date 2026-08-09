<?php
session_start();
include("../includes/db.php");
include("../includes/header.php");

/* =========================
   LOAD SETS FROM DATABASE
========================= */
$mcqSets = mysqli_query($conn, "SELECT * FROM mcq_question_sets ORDER BY id ASC");
$theorySets = mysqli_query($conn, "SELECT * FROM theory_question_sets ORDER BY id ASC");
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Hard security block keeping components from shifting layout bounds */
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
    min-width: 0; /* Safeguards parental dimensions from bursting on deep rendering levels */
    max-width: 100%;
    box-sizing: border-box;
}

.page-box { 
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    background: white; 
    padding: 25px; 
    border-radius: 12px; 
    box-shadow: 0 5px 20px rgba(0,0,0,.08); 
    box-sizing: border-box;
}

.page-box h3 {
    color: #0f172a;
    font-size: 20px;
    font-weight: 700;
    margin: 0;
}

/* Subtext styling */
.section-description {
    color: #64748b;
    font-size: 14px;
    margin-top: 6px;
    margin-bottom: 20px;
}

/* ── OVERFLOW INTERFACE PROTECTION LAYERS ── */
.table-overflow-wrapper {
    width: 100%;
    overflow-x: auto; /* Contains cell spilling securely within the panel element card boundary */
    -webkit-overflow-scrolling: touch;
    margin-bottom: 30px;
    box-sizing: border-box;
}

table { 
    width: 100%; 
    border-collapse: collapse; 
    min-width: 750px; /* Locks clear layout dimensions when parsed over screen reductions */
}

th { 
    background: #1e293b; 
    color: white; 
    padding: 14px 12px; 
    text-align: left; 
    font-size: 14px;
    font-weight: 600;
}

td { 
    padding: 14px 12px; 
    border-bottom: 1px solid #e2e8f0; 
    vertical-align: middle; 
    color: #334155;
    font-size: 14px;
}

/* Enhanced Action Placement Architecture */
.action-cell-flex {
    display: flex;
    gap: 8px; /* Standardizes margin gap pacing between elements uniformly */
    align-items: center;
    flex-wrap: wrap;
}

/* Enhanced Button Component Spacing Rules */
.btn { 
    padding: 8px 14px; 
    background: #2563eb; 
    color: white; 
    text-decoration: none; 
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 600;
    transition: background 0.15s ease;
    white-space: nowrap; /* Stops action labels from breaking awkwardly into split lines */
}

.btn:hover { background: #1d4ed8; }

.green { background: #16a34a; }
.green:hover { background: #15803d; }

/* Toast Notifications */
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
    from { opacity: 0; transform: translateX(100%); }
    to { opacity: 1; transform: translateX(0); }
}
@keyframes fadeOut {
    from { opacity: 1; transform: translateX(0); }
    to { opacity: 0; transform: translateX(100%); }
}

/* ── LAYOUT SCREEN BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Collapses sidebar grid nicely on multi-tier mobile monitors */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 15px 10px;
    }
    .page-box {
        padding: 20px 15px;
    }
    .page-box h3 {
        font-size: 18px;
    }
}
</style>

<div class="main-container">
<?php include("../includes/sidebar.php"); ?>

<div class="content">
<div class="page-box">

    <?php if(isset($_GET['msg'])): ?>
        <?php if($_GET['msg'] == "mcq_scheduled"): ?>
            <div id="status-toast" class="toast">MCQ Exam Scheduled Successfully</div>
        <?php endif; ?>

        <?php if($_GET['msg'] == "theory_scheduled"): ?>
            <div id="status-toast" class="toast">Theory Exam Scheduled Successfully</div>
        <?php endif; ?>
    <?php endif; ?>

    <h3 style="margin-top: 10px;">MCQ Question Sets</h3>
    <p class="section-description">Select a set below to schedule an MCQ exam.</p>

    <div class="table-overflow-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">S.N.</th>
                    <th>Set Name</th>
                    <th style="width: 320px;">Available System Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sn_mcq = 1; 
                while($row = mysqli_fetch_assoc($mcqSets)){ 
                ?>
                <tr>
                    <td><b><?= $sn_mcq++ ?>.</b></td>
                    <td><?= htmlspecialchars($row['set_name']) ?></td>
                    <td>
                        <div class="action-cell-flex">
                            <a class="btn" href="../candidate/view_mcq_set.php?id=<?= $row['id'] ?>">View</a>
                            <a class="btn green" href="schedule_mcq.php?id=<?= $row['id'] ?>">Schedule Exam</a>
                            <a class="btn" style="background:#ef4444;" href="delete_mcq_set.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this MCQ Set?')">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
                
                <?php if(mysqli_num_rows($mcqSets) == 0): ?>
                    <tr><td colspan="3" style="text-align: center; color: #94a3b8; padding: 30px 10px;">No MCQ Question papers have been created yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h3 style="margin-top: 15px;">Theory Question Sets</h3>
    <p class="section-description">Select a set below to schedule a theory exam.</p>

    <div class="table-overflow-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">S.N.</th>
                    <th>Set Name</th>
                    <th style="width: 320px;">Available System Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sn_theory = 1; 
                while($row = mysqli_fetch_assoc($theorySets)){ 
                ?>
                <tr>
                    <td><b><?= $sn_theory++ ?>.</b></td>
                    <td><?= htmlspecialchars($row['set_name']) ?></td>
                    <td>
                        <div class="action-cell-flex">
                            <a class="btn" href="../candidate/view_theory_set.php?id=<?= $row['id'] ?>">View</a>
                            <a class="btn green" href="schedule_theory.php?id=<?= $row['id'] ?>">Schedule Exam</a>
                            <a class="btn" style="background:#ef4444;" href="delete_theory_set.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this Theory Set?')">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>

                <?php if(mysqli_num_rows($theorySets) == 0): ?>
                    <tr><td colspan="3" style="text-align: center; color: #94a3b8; padding: 30px 10px;">No Theory Question papers have been created yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</div>
</div>

<script>
// Automatically dismiss system confirmation messages after 2 seconds
document.addEventListener("DOMContentLoaded", function() {
    let toastElement = document.getElementById("status-toast");
    if(toastElement) {
        setTimeout(function() {
            toastElement.style.animation = "fadeOut 0.4s ease forwards";
            setTimeout(function() {
                toastElement.remove();
            }, 400);
        }, 2000);
    }
});
</script>

<?php include("../includes/footer.php"); ?>