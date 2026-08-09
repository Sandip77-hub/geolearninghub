<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
include("../includes/db.php");
include("../includes/header.php");

/* ==========================================================================
   1. CORE RUNTIME ACTIONS (UPLOAD / DELETE / UPDATE)
   ========================================================================== */

// ACTION A: UPLOAD NOTES
if(isset($_POST['upload'])){
    // Sanitize basic raw string insertions
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $file = $_FILES['pdf']['name'];
    $tmp  = $_FILES['pdf']['tmp_name'];

    $folder = "../uploads/notes/";
    
    // Auto-create folder route split if it doesn't exist
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $file_path = $folder . time() . "_" . basename($file);

    if(move_uploaded_file($tmp, $file_path)){
        mysqli_query($conn,
            "INSERT INTO notes (title, description, file_name, file_path)
            VALUES ('$title', '$description', '$file', '$file_path')"
        );
        $msg = "success";
    } else {
        $msg = "error";
    }
}

// ACTION B: DELETE NOTE
if(isset($_POST['delete_note'])) {
    $note_id = intval($_POST['note_id']);
    
    // First retrieve the target file path to clean server disk space
    $file_query = mysqli_query($conn, "SELECT file_path FROM notes WHERE id = $note_id");
    if($file_row = mysqli_fetch_assoc($file_query)) {
        if(file_exists($file_row['file_path'])) {
            unlink($file_row['file_path']); // Destroys storage trace from the directory
        }
    }
    
    mysqli_query($conn, "DELETE FROM notes WHERE id = $note_id");
    $msg = "delete_success";
}

// ACTION C: UPDATE NOTE TITLE (INLINE EDIT)
if(isset($_POST['update_title'])) {
    $note_id = intval($_POST['note_id']);
    $new_title = mysqli_real_escape_string($conn, $_POST['new_title']);
    
    if(!empty($new_title)) {
        mysqli_query($conn, "UPDATE notes SET title = '$new_title' WHERE id = $note_id");
        $msg = "update_success";
    } else {
        $msg = "error";
    }
}

/* ==========================================================================
   2. DATA REPO COMPILATION
   ========================================================================== */
$notes = mysqli_query($conn, "SELECT * FROM notes ORDER BY id DESC");
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Hard security block against unwanted layout spilling */
}

.main-container {
    display: flex;
    min-height: calc(100vh - 60px);
    background-color: #f1f5f9;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

.content {
    flex: 1;
    padding: 40px 20px;
    min-width: 0; /* Keeps layout modules from bursting past structural boundaries */
    max-width: 100%;
    box-sizing: border-box;
}

.admin-workspace {
    max-width: 1100px;
    margin: 0 auto;
    width: 100%;
    box-sizing: border-box;
}

/* ── COMPACT WRAPPER PANEL ── */
.upload-box {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0px 4px 20px rgba(15, 23, 42, 0.04);
    border: 1px solid #e2e8f0;
    margin-bottom: 40px;
    width: 100%;
    box-sizing: border-box;
}

.upload-box h2 {
    font-size: 22px;
    color: #0f172a;
    margin: 0 0 20px 0;
    font-weight: 700;
}

/* ── FORM ELEMENTS ── */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    width: 100%;
    box-sizing: border-box;
}

.form-group-full {
    grid-column: span 2;
}

input[type="text"], textarea, input[type="file"] {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 15px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #f8fafc;
    box-sizing: border-box;
    font-size: 14px;
    color: #334155;
}

textarea {
    resize: vertical;
    height: 80px;
}

button.submit-btn {
    width: 100%;
    padding: 14px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    transition: background 0.2s;
    box-sizing: border-box;
}

button.submit-btn:hover {
    background: #1d4ed8;
}

/* ── NOTIFICATION BANNERS ── */
.alert-status {
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 20px;
}
.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
.info { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }

/* ── DATA REGISTRY MANAGEMENT GRID (TABLE) ── */
.registry-panel {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0px 4px 20px rgba(15, 23, 42, 0.04);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    width: 100%;
    box-sizing: border-box;
}

.registry-title {
    padding: 20px 25px;
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
}

.table-overflow-wrapper {
    width: 100%;
    overflow-x: auto; /* Contains local data overflows securely inside card walls */
    -webkit-overflow-scrolling: touch;
    box-sizing: border-box;
}

.management-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 14px;
    min-width: 800px; /* Forces stable column proportions when rendered inside small screen views */
}

.management-table th {
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    padding: 14px 20px;
    border-bottom: 1px solid #e2e8f0;
}

.management-table td {
    padding: 16px 20px;
    border-bottom: 1px solid #e2e8f0;
    color: #334155;
    vertical-align: middle;
}

/* Inline Edit Controls */
.inline-edit-form {
    display: flex;
    gap: 8px;
    align-items: center;
}

.inline-input {
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 13px;
    width: 240px;
}

.save-action-btn {
    padding: 8px 12px;
    background: #0f172a;
    color: #ffffff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.save-action-btn:hover { background: #1e293b; }

/* Action Links & Danger Control Triggers */
.view-doc-link {
    color: #2563eb;
    text-decoration: none;
    font-weight: 500;
    white-space: nowrap;
}
.view-doc-link:hover { text-decoration: underline; }

.delete-action-btn {
    padding: 8px 14px;
    background: #ef4444;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    transition: background 0.2s;
    white-space: nowrap;
}

.delete-action-btn:hover { background: #dc2626; }

/* ── RESPONSIVE ADAPTATION MEDIA RULES ── */
@media (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Shifts layouts smoothly into uniform single blocks on tablets */
    }
}

@media (max-width: 768px) {
    .content {
        padding: 25px 12px;
    }
    .upload-box {
        padding: 20px 15px;
    }
    .form-grid { 
        grid-template-columns: 1fr; 
        gap: 0; 
    }
    .form-group-full { 
        grid-column: span 1; 
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="admin-workspace">

            <div class="upload-box">
                <h2>Upload Notes Repository (PDF)</h2>

                <?php if(isset($msg) && $msg == "success"): ?>
                    <div class="alert-status success"><i class="fa fa-check-circle"></i> Document uploaded and registered successfully.</div>
                <?php elseif(isset($msg) && $msg == "delete_success"): ?>
                    <div class="alert-status info"><i class="fa fa-info-circle"></i> File has been permanently removed from system index.</div>
                <?php elseif(isset($msg) && $msg == "update_success"): ?>
                    <div class="alert-status success"><i class="fa fa-check-circle"></i> Note Title modified successfully.</div>
                <?php elseif(isset($msg) && $msg == "error"): ?>
                    <div class="alert-status error"><i class="fa fa-exclamation-triangle"></i> Action execution blocked. Verify parameters.</div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div>
                            <label style="font-size:13px; font-weight:600; color:#475569;">Note Title</label>
                            <input type="text" name="title" placeholder="e.g., Chapter 1: Introduction to Surveying" required>
                        </div>
                        <div>
                            <label style="font-size:13px; font-weight:600; color:#475569;">Select Document Asset</label>
                            <input type="file" name="pdf" accept="application/pdf" required>
                        </div>
                        <div class="form-group-full">
                            <label style="font-size:13px; font-weight:600; color:#475569;">Summary Description</label>
                            <textarea name="description" placeholder="Provide a brief abstract breakdown of chapters covered inside this PDF..."></textarea>
                        </div>
                    </div>

                    <button type="submit" name="upload" class="submit-btn">
                        <i class="fa fa-cloud-upload"></i> Upload Note
                    </button>
                </form>
            </div>

            <div class="registry-panel">
                <div class="registry-title">Active Database File Matrix</div>
                
                <div class="table-overflow-wrapper">
                    <table class="management-table">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Edit Document Title</th>
                                <th style="width: 30%;">Abstract Description</th>
                                <th style="width: 15%;">Asset Access</th>
                                <th style="width: 15%; text-align: center;">System Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($notes) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($notes)) { ?>
                                    <tr>
                                        <td>
                                            <form method="POST" class="inline-edit-form">
                                                <input type="hidden" name="note_id" value="<?php echo $row['id']; ?>">
                                                <input type="text" name="new_title" value="<?php echo htmlspecialchars($row['title']); ?>" class="inline-input" required>
                                                <button type="submit" name="update_title" class="save-action-btn">
                                                    <i class="fa fa-save"></i> Save
                                                </button>
                                            </form>
                                        </td>
                                        
                                        <td style="color:#64748b; font-size:13px;">
                                            <?php echo !empty($row['description']) ? htmlspecialchars($row['description']) : '<em>No layout description given.</em>'; ?>
                                        </td>
                                        
                                        <td>
                                            <a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" class="view-doc-link">
                                                <i class="fa fa-file-pdf-o" style="color:#dc2626"></i> View PDF
                                            </a>
                                        </td>
                                        
                                        <td style="text-align: center;">
                                            <form method="POST" onsubmit="return confirm('Warning! Are you sure you want to delete this file asset permanently from live configurations?');">
                                                <input type="hidden" name="note_id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" name="delete_note" class="delete-action-btn">
                                                    <i class="fa fa-trash-o"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: #94a3b8; padding: 40px 20px;">
                                        <i class="fa fa-folder-open-o" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                                        No active resources found in system records.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</div>

<?php include("../includes/footer.php"); ?>