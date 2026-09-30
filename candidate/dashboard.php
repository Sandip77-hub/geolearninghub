<?php
// Session initialization must happen before anything else triggers output
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

// Get the user's role from session (Fallback to empty string if not set)
$user_role = $_SESSION['role'] ?? ''; 

/* If your system doesn't store 'role' in $_SESSION yet, uncomment the lines below to fetch it:
$user_id = $_SESSION['user_id'];
$user_res = mysqli_query($conn, "SELECT role FROM users WHERE id = '$user_id'");
if($user_row = mysqli_fetch_assoc($user_res)) {
    $user_role = $user_row['role'];
}
*/

/* ── PROCESS NOTICE UPDATE (BACK-END RULE) ── */
if (isset($_POST['update_notice'])) {
    // Extra security check: reject if someone manually alters the HTML to submit the form
    if ($user_role !== 'admin' && $user_role !== 'manager') {
        echo "<script>alert('Unauthorized action.'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }

    $notice_id = mysqli_real_escape_string($conn, $_POST['notice_id']);
    $notice_title = mysqli_real_escape_string($conn, $_POST['notice_title']);
    $notice_description = mysqli_real_escape_string($conn, $_POST['notice_description']);

    $update_query = "UPDATE notices SET notice_title = '$notice_title', notice_description = '$notice_description' WHERE id = '$notice_id'";
    
    if (mysqli_query($conn, $update_query)) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "<script>alert('Error updating notice. Please try again.');</script>";
    }
}

include("../includes/header.php");

/* ── FETCH DYNAMIC METRICS ── */
$student_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role != 'admin'");
$total_students = mysqli_fetch_assoc($student_query)['total'] ?? 0;

$mcq_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM mcq_questions");
$mcq_total = mysqli_fetch_assoc($mcq_count_query)['total'] ?? 0;

$theory_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM theory_questions");
$theory_total = mysqli_fetch_assoc($theory_count_query)['total'] ?? 0;
$total_questions = $mcq_total + $theory_total;

$mcq_sets_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM mcq_question_sets");
$mcq_sets_total = mysqli_fetch_assoc($mcq_sets_query)['total'] ?? 0;

$theory_sets_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM theory_question_sets");
$theory_sets_total = mysqli_fetch_assoc($theory_sets_query)['total'] ?? 0;
$total_sets = $mcq_sets_total + $theory_sets_total;
?>

<style>
/* ── CORE LAYOUT ── */
html, body { max-width: 100%; overflow-x: hidden; }
.main-container { display: flex; width: 100%; min-height: calc(100vh - 50px); box-sizing: border-box; padding-left: 100px; }
.content { padding: 20px; flex: 1; min-width: 0; box-sizing: border-box; }

/* ── DASHBOARD HEADER WITH LOGO ── */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.dashboard-header h1 {
    margin: 0;
}

.dashboard-logo {
    height: 80px;
    width: auto;
    object-fit: contain;
    margin-right: 25px;
}

/* ── NOTICES STYLING ── */
.notice-container { background: white; border-radius: 10px; box-shadow: 0px 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; overflow: hidden; }
.notice-title { background: #f1f5f9; padding: 15px 20px; font-weight: bold; color: #1e293b; border-bottom: 1px solid #e2e8f0; }
.notice-box { padding: 10px 20px; }
.notice-item { padding: 12px 0; padding-right: 90px; word-wrap: break-word; position: relative; }
.notice-item span { color: #475569; font-size: 14px; display: block; margin-top: 4px; }
.edit-notice-btn { position: absolute; right: 10px; top: 15px; background: #2563eb; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; display: flex; align-items: center; gap: 5px; font-size: 13px; font-weight: 500; transition: background 0.2s; }
.edit-notice-btn:hover { background: #1d4ed8; }

/* ── DASHBOARD CARDS ── */
.dashboard-cards { display: flex; gap: 20px; flex-wrap: wrap; width: 100%; }
.card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0px 4px 15px rgba(0,0,0,0.06); flex: 1; min-width: 240px; display: flex; align-items: center; gap: 20px; border-left: 5px solid #2563eb; }
.card-icon { font-size: 35px; color: #3b82f6; background: #eff6ff; width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; border-radius: 10px; }
.card-info h2 { margin: 0; font-size: 28px; color: #1e293b; }
.card-info p { margin: 4px 0 0 0; color: #64748b; font-weight: 500; }

/* ── EQUAL SIZE PROMO CARDS (3-COLUMN GRID) ── */
.promo-card {
    display: flex;
    gap: 20px;
    margin-top: 30px;
    width: 100%;
    align-items: stretch;
}

.promo-banner,
.promo-qr-container {
    flex: 1;
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.06);
    border-top: 4px solid #2563eb;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
}

.promo-banner img {
    width: 100%;
    max-height: 200px;
    object-fit: contain;
    border-radius: 8px;
}

.promo-qr-container img {
    width: 100%;
    max-width: 150px;
    height: auto;
    object-fit: contain;
    border-radius: 6px;
}

.promo-qr-container span {
    margin-top: 12px;
    font-weight: 700;
    color: #1e293b;
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ── MODAL DIALOG STYLING ── */
.modal-backdrop { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; z-index: 9999; }
.modal-content { background: white; padding: 25px; border-radius: 12px; width: 90%; max-width: 500px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); animation: modalFadeIn 0.2s ease-out; }
.modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; }
.modal-header h3 { margin: 0; color: #1e293b; font-size: 18px; }
.close-modal { border: none; background: transparent; font-size: 24px; color: #94a3b8; cursor: pointer; line-height: 1; }
.close-modal:hover { color: #475569; }
.form-group { margin-bottom: 16px; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #475569; }
.form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; font-size: 14px; color: #1e293b; }
.form-group input:focus, .form-group textarea:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
.modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; }
.close-modal-btn { background: #f1f5f9; border: none; padding: 9px 16px; border-radius: 6px; cursor: pointer; color: #475569; font-weight: 500; font-size: 14px; }
.close-modal-btn:hover { background: #e2e8f0; }
.save-modal-btn { background: #2563eb; color: white; border: none; padding: 9px 16px; border-radius: 6px; cursor: pointer; font-weight: 500; font-size: 14px; }
.save-modal-btn:hover { background: #1d4ed8; }

@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Responsive collapse for small screens */
@media (max-width: 992px) {
    .promo-card {
        flex-direction: column;
    }
}
</style>

<div class="main-container">
    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="dashboard-header">
            <h1>Dashboard</h1>
            <img src="../assets/images/image.png" alt="Special Hand Book Logo" class="dashboard-logo">
        </div>

        <div class="notice-container">
            <div class="notice-title">
                <i class="fa fa-bullhorn" style="color: #2563eb; margin-right: 5px;"></i> Latest Notices
            </div>

            <div class="notice-box">
                <?php
                // Fetch ONLY the latest 3 active notices
                $notice = mysqli_query($conn, "
                    SELECT * FROM notices 
                    WHERE CURDATE() BETWEEN from_date AND to_date
                    ORDER BY id DESC 
                    LIMIT 3
                ");

                if(mysqli_num_rows($notice) > 0){
                    while($row = mysqli_fetch_assoc($notice)){
                        $notice_json = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                        
                        echo "<div class='notice-item'>";
                        echo "<strong>" . htmlspecialchars($row['notice_title']) . "</strong>";
                        echo "<span>" . htmlspecialchars($row['notice_description']) . "</span>";
                        
                        // FRONT-END CONDITIONAL: Check if user is an admin or manager
                        if ($user_role === 'admin' || $user_role === 'manager') {
                            echo "
                            <button type='button' class='edit-notice-btn' data-notice='{$notice_json}'>
                                <i class='fa fa-edit'></i> Edit
                            </button>
                            ";
                        }
                        
                        echo "</div>";
                        echo "<hr style='border: 0; border-top: 1px solid #f1f5f9;'>";
                    }
                } else {
                    echo "<p style='padding:10px; color: #64748b;'>No active updates running currently.</p>";
                }
                ?>
            </div>
        </div>

        <div class="dashboard-cards">
            <div class="card" style="border-left-color: #2563eb;">
                <div class="card-icon"><i class="fa fa-users"></i></div>
                <div class="card-info">
                    <h2><?php echo $total_students; ?></h2>
                    <p>Enrolled Candidates</p>
                </div>
            </div>

            <div class="card" style="border-left-color: #16a34a;">
                <div class="card-icon" style="color: #16a34a; background: #f0fdf4;"><i class="fa fa-book"></i></div>
                <div class="card-info">
                    <h2><?php echo $total_questions; ?></h2>
                    <p>Total Question Pool</p>
                </div>
            </div>

            <div class="card" style="border-left-color: #ea580c;">
                <div class="card-icon" style="color: #ea580c; background: #fff7ed;"><i class="fa fa-file-text"></i></div>
                <div class="card-info">
                    <h2><?php echo $total_sets; ?></h2>
                    <p>Active Mock Exam Sets</p>
                </div>
            </div>
        </div>

        <!-- ── PROMO CARDS (BOOK 1, BOOK 2, QR CODE) ── -->
        <div class="promo-card">
            <div class="promo-banner">
                <img src="../assets/images/promo.jpeg" alt="Special Hand Book Booster Dose">
            </div>
            
            <div class="promo-banner">
                <img src="../assets/images/coverpage.jpeg" alt="Special Hand Book Amin Booster Dose 2nd Edition">
            </div>
            
            <div class="promo-qr-container">
                <img src="../assets/images/qr.jpeg" alt="QR Code">
                <span><i class="fa fa-qrcode" style="color: #2563eb;"></i> Scan to Subscribe</span><br>
                    <a href="https://www.youtube.com/@SpecialHandBookAmin">
                    Special Hand Book,अमिन,चौथो तह - ई.सुदिप पौडेल</a>
            </div>
        </div>
    </div> <!-- end .content -->
</div>

<!-- ── HIDDEN MODAL COMPONENT (Only functional for elevated roles) ── -->
<?php if ($user_role === 'admin' || $user_role === 'manager'): ?>
<div id="editNoticeModal" class="modal-backdrop" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Notice Panel</h3>
            <button type="button" class="close-modal">&times;</button>
        </div>
        <form action="" method="POST">
            <input type="hidden" name="notice_id" id="modal_notice_id">
            
            <div class="form-group">
                <label for="modal_notice_title">Notice Title</label>
                <input type="text" name="notice_title" id="modal_notice_title" required>
            </div>
            
            <div class="form-group">
                <label for="modal_notice_description">Notice Description</label>
                <textarea name="notice_description" id="modal_notice_description" rows="5" required></textarea>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="close-modal-btn">Cancel</button>
                <button type="submit" name="update_notice" class="save-modal-btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-notice-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const data = JSON.parse(this.getAttribute('data-notice'));
        
        document.getElementById('modal_notice_id').value = data.id;
        document.getElementById('modal_notice_title').value = data.notice_title;
        document.getElementById('modal_notice_description').value = data.notice_description;
        
        document.getElementById('editNoticeModal').style.display = 'flex';
    });
});

document.querySelectorAll('.close-modal, .close-modal-btn').forEach(element => {
    element.addEventListener('click', () => {
        document.getElementById('editNoticeModal').style.display = 'none';
    });
});

window.addEventListener('click', (e) => {
    const backdrop = document.getElementById('editNoticeModal');
    if (e.target === backdrop) {
        backdrop.style.display = 'none';
    }
});
</script>
<?php endif; ?>

<?php include("../includes/footer.php"); ?>