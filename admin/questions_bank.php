<?php
session_start();
include("../includes/db.php");

// Set timezone explicitly to Nepal Time (UTC+05:45)
date_default_timezone_set('Asia/Kathmandu');

/* =========================================
   HANDLE DELETE SCHEDULED EXAM ACTION
   (must run BEFORE header.php outputs any HTML)
========================= */
if (isset($_GET['action']) && $_GET['action'] == 'delete_schedule' && isset($_GET['schedule_id']) && isset($_GET['type'])) {
    $schedule_id = intval($_GET['schedule_id']);
    $type = $_GET['type'];
    
    // Choose appropriate table based on exam type
    $table = ($type === 'theory') ? 'active_theory_exam' : 'active_mcq_exam';
    $deleteQuery = "DELETE FROM $table WHERE id = $schedule_id";

    // Get target page name clean of query string parameters
    $targetPage = basename($_SERVER['PHP_SELF']);

    if (mysqli_query($conn, $deleteQuery)) {
        header("Location: " . $targetPage . "?msg=schedule_deleted&open_modal=1");
        exit();
    } else {
        header("Location: " . $targetPage . "?msg=delete_error&open_modal=1");
        exit();
    }
}

include("../includes/header.php");

/* =========================
   LOAD SETS FROM DATABASE
========================= */
$mcqSets = mysqli_query($conn, "SELECT * FROM mcq_question_sets ORDER BY id ASC");
$theorySets = mysqli_query($conn, "SELECT * FROM theory_question_sets ORDER BY id ASC");

/* =======================================================
   LOAD ACTIVE/UPCOMING SCHEDULED EXAMS (MCQ & THEORY)
======================================================= */
$current_nepal_time = date('Y-m-d H:i:s');
$scheduledExams = mysqli_query($conn, "
    SELECT a.id, a.set_id, a.start_datetime, a.end_datetime, 
           COALESCE(a.status, 'Scheduled') AS status, 
           m.set_name, 'mcq' AS exam_type
    FROM active_mcq_exam a
    JOIN mcq_question_sets m ON a.set_id = m.id
    WHERE a.end_datetime >= '$current_nepal_time'
    
    UNION ALL
    
    SELECT t.id, t.set_id, t.start_datetime, t.end_datetime, 
           COALESCE(t.status, 'Scheduled') AS status, 
           ts.set_name, 'theory' AS exam_type
    FROM active_theory_exam t
    JOIN theory_question_sets ts ON t.set_id = ts.id
    WHERE t.end_datetime >= '$current_nepal_time'
    
    ORDER BY start_datetime ASC
");
?>

<style>
/* ── CORE LAYOUT ── */
html, body {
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

.page-header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.page-box h3 {
    color: #0f172a;
    font-size: 20px;
    font-weight: 700;
    margin: 0;
}

.section-description {
    color: #64748b;
    font-size: 14px;
    margin-top: 6px;
    margin-bottom: 20px;
}

/* ── TABLES & BUTTONS ── */
.table-overflow-wrapper {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin-bottom: 30px;
    box-sizing: border-box;
}

table { 
    width: 100%; 
    border-collapse: collapse; 
    min-width: 750px;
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

.action-cell-flex {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}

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
    white-space: nowrap;
    border: none;
    cursor: pointer;
}

.btn:hover { background: #1d4ed8; }
.green { background: #16a34a; }
.green:hover { background: #15803d; }
.purple { background: #7c3aed; }
.purple:hover { background: #6d28d9; }
.red { background: #ef4444; }
.red:hover { background: #dc2626; }

/* Status & Type Badges */
.badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}
.badge-scheduled { background: #dbeafe; color: #1e40af; }
.badge-completed { background: #dcfce7; color: #166534; }
.badge-mcq { background: #f3e8ff; color: #6b21a8; }
.badge-theory { background: #ffedd5; color: #9a3412; }

/* Toast Notifications */
.toast {
    position: fixed; 
    top: 90px; 
    right: 20px;
    color: white;
    padding: 15px 20px; 
    border-radius: 8px;
    font-weight: bold; 
    z-index: 99999;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    animation: slideIn 0.4s ease forwards;
}
.toast-success { background: #16a34a; }
.toast-error { background: #ef4444; }

@keyframes slideIn {
    from { opacity: 0; transform: translateX(100%); }
    to { opacity: 1; transform: translateX(0); }
}
@keyframes fadeOut {
    from { opacity: 1; transform: translateX(0); }
    to { opacity: 0; transform: translateX(100%); }
}

/* ── MODALS ── */
.modal-overlay {
    display: none; 
    position: fixed; 
    top: 0; 
    left: 0; 
    width: 100%; 
    height: 100%; 
    background: rgba(15, 23, 42, 0.6); 
    backdrop-filter: blur(3px);
    z-index: 10000; 
    justify-content: center; 
    align-items: center;
}

.modal-content {
    background: white; 
    width: 90%; 
    max-width: 900px; 
    max-height: 85vh; 
    border-radius: 12px; 
    padding: 25px; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
    display: flex;
    flex-direction: column;
    animation: fadeIn 0.25s ease-in-out;
}

.confirm-modal-content {
    max-width: 420px;
    text-align: center;
    padding: 30px 25px;
}

.modal-header {
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    margin-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 12px;
}

.modal-header h4 {
    margin: 0;
    font-size: 18px;
    color: #0f172a;
}

.modal-close {
    font-size: 24px; 
    font-weight: bold; 
    cursor: pointer; 
    color: #64748b;
    border: none;
    background: transparent;
}

.modal-close:hover { color: #0f172a; }

.confirm-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
    margin-top: 25px;
}

.btn-secondary {
    background: #94a3b8;
    color: white;
}
.btn-secondary:hover { background: #64748b; }

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

@media screen and (max-width: 992px) {
    .main-container { flex-direction: column; }
}

@media screen and (max-width: 768px) {
    .content { padding: 15px 10px; }
    .page-box { padding: 20px 15px; }
    .page-box h3 { font-size: 18px; }
}
</style>

<div class="main-container">
<?php include("../includes/sidebar.php"); ?>

<div class="content">
<div class="page-box">

    <!-- Notification Toast Messages -->
    <?php if(isset($_GET['msg'])): ?>
        <?php if($_GET['msg'] == "mcq_scheduled"): ?>
            <div id="status-toast" class="toast toast-success">MCQ Exam Scheduled Successfully</div>
        <?php endif; ?>
        <?php if($_GET['msg'] == "theory_scheduled"): ?>
            <div id="status-toast" class="toast toast-success">Theory Exam Scheduled Successfully</div>
        <?php endif; ?>
        <?php if($_GET['msg'] == "schedule_deleted"): ?>
            <div id="status-toast" class="toast toast-success">Scheduled Exam Deleted Successfully</div>
        <?php endif; ?>
        <?php if($_GET['msg'] == "delete_error"): ?>
            <div id="status-toast" class="toast toast-error">Failed to delete scheduled exam.</div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Top Header -->
    <div class="page-header-top">
        <h3>MCQ Question Sets</h3>
        <button class="btn purple" onclick="openScheduleModal()">View Scheduled Exams</button>
    </div>

    <p class="section-description">Select a set below to schedule an MCQ exam.</p>

    <!-- MCQ SETS TABLE -->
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
                            <a class="btn red" href="delete_mcq_set.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this MCQ Set?')">Delete</a>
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

    <!-- THEORY SETS TABLE -->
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
                            <a class="btn red" href="delete_theory_set.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this Theory Set?')">Delete</a>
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

<!-- SCHEDULED EXAMS MODAL -->
<div id="scheduleModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Active & Upcoming Scheduled Exams</h4>
            <button class="modal-close" onclick="closeScheduleModal()">&times;</button>
        </div>
        <div class="table-overflow-wrapper" style="margin-bottom: 0;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">S.N.</th>
                        <th>Type</th>
                        <th>Set Name</th>
                        <th>Scheduled Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Status</th>
                        <th style="width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sn_sch = 1;
                    if($scheduledExams && mysqli_num_rows($scheduledExams) > 0):
                        while($sch = mysqli_fetch_assoc($scheduledExams)): 
                    ?>
                        <tr>
                            <td><b><?= $sn_sch++ ?>.</b></td>
                            <td>
                                <span class="badge <?= $sch['exam_type'] == 'mcq' ? 'badge-mcq' : 'badge-theory' ?>">
                                    <?= strtoupper($sch['exam_type']) ?>
                                </span>
                            </td>
                            <td><b>Set <?= htmlspecialchars($sch['set_name']) ?></b></td>
                            <td>
                                <span style="font-weight: 600; color: #0f172a;">
                                    <?= date("d M, Y", strtotime($sch['start_datetime'])) ?>
                                </span>
                            </td>
                            <td><?= date("h:i A", strtotime($sch['start_datetime'])) ?></td>
                            <td><?= date("h:i A", strtotime($sch['end_datetime'])) ?></td>
                            <td>
                                <span class="badge <?= $sch['status'] == 'Completed' ? 'badge-completed' : 'badge-scheduled' ?>">
                                    <?= htmlspecialchars($sch['status']) ?>
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn red" onclick="triggerDeleteConfirm(<?= $sch['id'] ?>, '<?= $sch['exam_type'] ?>')">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: #94a3b8; padding: 25px;">
                                No active or upcoming exams scheduled.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DELETE CONFIRMATION MODAL -->
<div id="deleteConfirmModal" class="modal-overlay" style="z-index: 10001;">
    <div class="modal-content confirm-modal-content">
        <h3 style="color: #ef4444; margin-bottom: 10px;">⚠️ Confirm Deletion</h3>
        <p style="color: #475569; font-size: 14px; margin: 0 0 15px 0;">Are you sure you want to cancel and delete this scheduled exam? This action cannot be undone.</p>
        <div class="confirm-actions">
            <button class="btn btn-secondary" onclick="closeConfirmModal()">Cancel</button>
            <a id="confirmDeleteBtn" href="#" class="btn red">Yes, Delete</a>
        </div>
    </div>
</div>

<script>
function openScheduleModal() {
    document.getElementById("scheduleModal").style.display = "flex";
}

function closeScheduleModal() {
    document.getElementById("scheduleModal").style.display = "none";
}

function triggerDeleteConfirm(scheduleId, examType) {
    const deleteUrl = "?action=delete_schedule&schedule_id=" + scheduleId + "&type=" + examType;
    document.getElementById("confirmDeleteBtn").setAttribute("href", deleteUrl);
    document.getElementById("deleteConfirmModal").style.display = "flex";
}

function closeConfirmModal() {
    document.getElementById("deleteConfirmModal").style.display = "none";
}

window.onclick = function(event) {
    let schedModal = document.getElementById("scheduleModal");
    let confirmModal = document.getElementById("deleteConfirmModal");
    
    if (event.target == confirmModal) {
        closeConfirmModal();
    } else if (event.target == schedModal) {
        closeScheduleModal();
    }
}

document.addEventListener("DOMContentLoaded", function() {
    // Auto-dismiss status toast notification on page
    let toastElement = document.getElementById("status-toast");
    if(toastElement) {
        setTimeout(function() {
            toastElement.style.animation = "fadeOut 0.4s ease forwards";
            setTimeout(function() {
                toastElement.remove();
            }, 400);
        }, 2500);
    }

    // Reopen scheduled exams modal after a delete action, showing the updated list
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('open_modal') === '1') {
        openScheduleModal();

        // Clean the URL so refresh/back doesn't reopen it again
        urlParams.delete('open_modal');
        const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
        window.history.replaceState({}, '', newUrl);
    }
});
</script>

<?php include("../includes/footer.php"); ?>