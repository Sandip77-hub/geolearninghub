<?php
/**
 * Notes Resource Panel
 * 
 * Displays the list of available notes and routes the student
 * to the dedicated secure full-window viewer page.
 */

include("../includes/db.php");
include("../includes/header.php");

$notes = mysqli_query($conn, "SELECT * FROM notes ORDER BY id DESC");
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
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
    padding: 40px 20px;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
}

.notes-container {
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
    box-sizing: border-box;
}

.page-header {
    margin-bottom: 30px;
    text-align: left;
}

.page-header h2 {
    font-size: 26px;
    color: #0f172a;
    margin: 0 0 6px 0;
    font-weight: 700;
}

.page-header p {
    font-size: 14px;
    color: #64748b;
    margin: 0;
}

/* ── NOTE RESOURCE CARDS ── */
.note-card {
    background: #ffffff;
    padding: 24px;
    margin-bottom: 20px;
    border-radius: 12px;
    box-shadow: 0px 4px 20px rgba(15, 23, 42, 0.04);
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: flex-start;
    gap: 20px;
    transition: all 0.2s ease-in-out;
    box-sizing: border-box;
}

.note-card:hover {
    transform: translateY(-2px);
    box-shadow: 0px 8px 30px rgba(15, 23, 42, 0.08);
    border-color: #cbd5e1;
}

.note-icon-frame {
    background: #eff6ff;
    color: #2563eb;
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.note-details {
    flex: 1;
    min-width: 0;
}

.note-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 8px;
}

.meta-badge {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    padding: 3px 8px;
    border-radius: 4px;
    background: #f1f5f9;
    color: #475569;
    white-space: nowrap;
}

.meta-badge.pdf {
    background: #fef2f2;
    color: #dc2626;
}

.note-title {
    font-size: 18px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.4;
    word-wrap: break-word;
}

.note-desc {
    margin-top: 8px;
    color: #475569;
    font-size: 14px;
    line-height: 1.6;
    word-wrap: break-word;
}

.view-action {
    display: flex;
    align-items: center;
    align-self: center;
    flex-shrink: 0;
}

.view-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: #1e293b;
    color: #ffffff;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s ease-in-out;
    white-space: nowrap;
}

.view-btn:hover {
    background: #2563eb;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
}

@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column;
    }
}

@media (max-width: 640px) {
    .content {
        padding: 20px 12px;
    }
    .note-card {
        flex-direction: column;
        gap: 16px;
        padding: 18px;
    }
    .view-action {
        width: 100%;
    }
    .view-btn {
        width: 100%;
        justify-content: center;
    }
    .page-header h2 {
        font-size: 22px;
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="notes-container">

            <div class="page-header">
                <h2>Study Notes & Reference Sheets</h2>
                <p>Click "View Notes" to securely load materials inside our custom isolated workspace viewer.</p>
            </div>

            <?php while($row = mysqli_fetch_assoc($notes)) { ?>
                <div class="note-card">
                    
                    <div class="note-icon-frame">
                        <i class="fa fa-file-pdf-o"></i>
                    </div>

                    <div class="note-details">
                        <div class="note-meta">
                            <span class="meta-badge pdf">E-Book</span>
                            <span class="meta-badge">Protected Access</span>
                        </div>
                        <div class="note-title">
                            <?php echo htmlspecialchars($row['title']); ?>
                        </div>
                        <div class="note-desc">
                            <?php echo htmlspecialchars($row['description']); ?>
                        </div>
                    </div>

                    <!-- Routes identification parameters safely onto the dedicated workspace frame page -->
                    <div class="view-action">
                        <a class="view-btn" href="../candidate/view_note.php?id=<?php echo urlencode($row['id']); ?>" target="_blank">
                            <i class="fa fa-eye"></i> View Notes
                        </a>
                    </div>

                </div>
            <?php } ?>

        </div>
    </div>

</div>

<?php include("../includes/footer.php"); ?>