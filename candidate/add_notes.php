<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
include("../includes/db.php");
include("../includes/header.php");

/* ==========================================================================
   1. CORE RUNTIME ACTIONS
   ========================================================================== */

// ACTION 1: CREATE NEW CHAPTER (WITH IMAGE UPLOAD)
if(isset($_POST['add_chapter'])){
    $chapter_name = mysqli_real_escape_string($conn, $_POST['chapter_name']);
    $image_path = null;

    if(!empty($chapter_name)){
        if(isset($_FILES['chapter_image']) && $_FILES['chapter_image']['error'] === UPLOAD_ERR_OK) {
            $img_file = $_FILES['chapter_image']['name'];
            $img_tmp  = $_FILES['chapter_image']['tmp_name'];
            $img_folder = "../uploads/chapters/";

            if (!file_exists($img_folder)) {
                mkdir($img_folder, 0777, true);
            }

            $img_ext = strtolower(pathinfo($img_file, PATHINFO_EXTENSION));
            $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif', 'webp');

            if(in_array($img_ext, $allowed_extensions)) {
                $target_path = $img_folder . time() . "_" . uniqid() . "." . $img_ext;
                if(move_uploaded_file($img_tmp, $target_path)) {
                    $image_path = $target_path;
                }
            }
        }

        if($image_path) {
            $stmt = mysqli_prepare($conn, "INSERT INTO chapters (chapter_name, image_path) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $chapter_name, $image_path);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO chapters (chapter_name) VALUES (?)");
            mysqli_stmt_bind_param($stmt, "s", $chapter_name);
        }

        if(mysqli_stmt_execute($stmt)) {
            $msg = "chapter_success";
        } else {
            $msg = "error";
        }
        mysqli_stmt_close($stmt);
    }
}

// ACTION 2: UPLOAD NOTE UNDER A CHAPTER
if(isset($_POST['upload'])){
    $chapter_id  = intval($_POST['chapter_id']);
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $file   = $_FILES['pdf']['name'];
    $tmp    = $_FILES['pdf']['tmp_name'];
    $folder = "../uploads/notes/";
    
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $file_path = $folder . time() . "_" . basename($file);

    if(move_uploaded_file($tmp, $file_path)){
        mysqli_query($conn,
            "INSERT INTO notes (chapter_id, title, description, file_name, file_path)
            VALUES ('$chapter_id', '$title', '$description', '$file', '$file_path')"
        );
        $msg = "success";
    } else {
        $msg = "error";
    }
}

// ACTION 3: DELETE NOTE
if(isset($_POST['delete_note'])) {
    $note_id = intval($_POST['note_id']);
    $file_query = mysqli_query($conn, "SELECT file_path FROM notes WHERE id = $note_id");
    if($file_row = mysqli_fetch_assoc($file_query)) {
        if(!empty($file_row['file_path']) && file_exists($file_row['file_path'])) {
            unlink($file_row['file_path']);
        }
    }
    mysqli_query($conn, "DELETE FROM notes WHERE id = $note_id");
    $msg = "delete_success";
}

// ACTION 4: UPDATE NOTE TITLE
if(isset($_POST['update_title'])) {
    $note_id = intval($_POST['note_id']);
    $new_title = mysqli_real_escape_string($conn, $_POST['new_title']);
    if(!empty($new_title)) {
        mysqli_query($conn, "UPDATE notes SET title = '$new_title' WHERE id = $note_id");
        $msg = "update_success";
    }
}

// ACTION 5: DELETE CHAPTER (DELETES CHAPTER & REMOVES PHYSICAL FILES)
if(isset($_POST['delete_chapter'])) {
    $chapter_id = intval($_POST['chapter_id']);

    // 1. Unlink chapter thumbnail image
    $ch_img_q = mysqli_query($conn, "SELECT image_path FROM chapters WHERE id = $chapter_id");
    if($ch_row = mysqli_fetch_assoc($ch_img_q)) {
        if(!empty($ch_row['image_path']) && file_exists($ch_row['image_path'])) {
            unlink($ch_row['image_path']);
        }
    }

    // 2. Unlink all associated PDF note files from server
    $notes_q = mysqli_query($conn, "SELECT file_path FROM notes WHERE chapter_id = $chapter_id");
    while($note_row = mysqli_fetch_assoc($notes_q)) {
        if(!empty($note_row['file_path']) && file_exists($note_row['file_path'])) {
            unlink($note_row['file_path']);
        }
    }

    // 3. Delete Chapter (ON DELETE CASCADE will clear notes in DB automatically)
    mysqli_query($conn, "DELETE FROM notes WHERE chapter_id = $chapter_id");
    mysqli_query($conn, "DELETE FROM chapters WHERE id = $chapter_id");

    $msg = "chapter_delete_success";
}

/* Fetch records for dropdowns & tables */
$chapters_list = mysqli_query($conn, "SELECT * FROM chapters ORDER BY id ASC");
$notes_query = mysqli_query($conn, "SELECT notes.*, chapters.chapter_name 
                                    FROM notes 
                                    LEFT JOIN chapters ON notes.chapter_id = chapters.id 
                                    ORDER BY notes.id DESC");
?>

<style>
html, body { max-width: 100%; overflow-x: hidden; }
.main-container { display: flex; min-height: calc(100vh - 60px); background-color: #f1f5f9; width: 100%; }
.content { flex: 1; padding: 40px 20px; min-width: 0; }
.admin-workspace { max-width: 1100px; margin: 0 auto; }
.upload-box { background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0px 4px 20px rgba(15, 23, 42, 0.04); border: 1px solid #e2e8f0; margin-bottom: 30px; }
.upload-box h2 { font-size: 20px; color: #0f172a; margin: 0 0 15px 0; font-weight: 700; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
input[type="text"], select, textarea, input[type="file"] { width: 100%; padding: 10px; margin-top: 6px; margin-bottom: 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc; font-size: 14px; box-sizing: border-box; }
textarea { height: 70px; resize: vertical; }
button.submit-btn { width: 100%; padding: 12px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600; }
button.submit-btn:hover { background: #1d4ed8; }
.alert-status { padding: 12px 16px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; }
.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
.info { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }

.registry-panel { background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; margin-bottom: 30px; }
.registry-title { padding: 18px 25px; font-size: 16px; font-weight: 700; color: #0f172a; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
.management-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
.management-table th, .management-table td { padding: 14px 18px; border-bottom: 1px solid #e2e8f0; }
.inline-edit-form { display: flex; gap: 6px; }
.inline-input { padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; width: 180px; }
.save-action-btn { padding: 6px 10px; background: #0f172a; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; }
.delete-action-btn { padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; }
.chapter-tag { background: #e0e7ff; color: #3730a3; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; }
</style>

<div class="main-container">
    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="admin-workspace">

            <?php if(isset($msg) && $msg == "chapter_success"): ?>
                <div class="alert-status success">New chapter added successfully.</div>
            <?php elseif(isset($msg) && $msg == "success"): ?>
                <div class="alert-status success">Document uploaded and registered successfully.</div>
            <?php elseif(isset($msg) && $msg == "delete_success"): ?>
                <div class="alert-status info">File deleted successfully.</div>
            <?php elseif(isset($msg) && $msg == "chapter_delete_success"): ?>
                <div class="alert-status info">Chapter and associated notes deleted successfully.</div>
            <?php elseif(isset($msg) && $msg == "update_success"): ?>
                <div class="alert-status success">Title updated successfully.</div>
            <?php elseif(isset($msg) && $msg == "error"): ?>
                <div class="alert-status error">An error occurred while processing your request.</div>
            <?php endif; ?>

            <!-- SECTION 1: ADD NEW CHAPTER -->
            <div class="upload-box">
                <h2>1. Add New Chapter</h2>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div>
                            <label style="font-size:13px; font-weight:600; color:#475569;">Chapter Title</label>
                            <input type="text" name="chapter_name" placeholder="e.g., Chapter 1: Introduction to Surveying" required>
                        </div>
                        <div>
                            <label style="font-size:13px; font-weight:600; color:#475569;">Chapter Image (Thumbnail)</label>
                            <input type="file" name="chapter_image" accept="image/*">
                        </div>
                    </div>
                    <button type="submit" name="add_chapter" class="submit-btn" style="margin-top: 10px;">Create Chapter</button>
                </form>
            </div>

            <!-- SECTION 2: CHAPTER MANAGEMENT -->
            <div class="registry-panel">
                <div class="registry-title">Manage Chapters</div>
                <table class="management-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Chapter Name</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($chapters_list, 0);
                        if(mysqli_num_rows($chapters_list) > 0): 
                            while($ch = mysqli_fetch_assoc($chapters_list)): ?>
                                <tr>
                                    <td><?php echo $ch['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($ch['chapter_name']); ?></strong></td>
                                    <td style="text-align: center;">
                                        <form method="POST" onsubmit="return confirm('Deleting this chapter will permanently remove all linked notes and files. Proceed?');">
                                            <input type="hidden" name="chapter_id" value="<?php echo $ch['id']; ?>">
                                            <button type="submit" name="delete_chapter" class="delete-action-btn">Delete Chapter</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; 
                        else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center; color: #94a3b8; padding: 20px;">No chapters found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- SECTION 3: UPLOAD NOTE UNDER CHAPTER -->
            <div class="upload-box">
                <h2>2. Upload Note under Chapter</h2>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div>
                            <label style="font-size:13px; font-weight:600; color:#475569;">Select Chapter</label>
                            <select name="chapter_id" required>
                                <option value="">-- Choose Chapter --</option>
                                <?php 
                                mysqli_data_seek($chapters_list, 0);
                                while($ch = mysqli_fetch_assoc($chapters_list)) { 
                                ?>
                                    <option value="<?php echo $ch['id']; ?>"><?php echo htmlspecialchars($ch['chapter_name']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:13px; font-weight:600; color:#475569;">Note/Topic Title</label>
                            <input type="text" name="title" placeholder="e.g., Topic 1.1 - Basic Principles" required>
                        </div>
                        <div>
                            <label style="font-size:13px; font-weight:600; color:#475569;">Select PDF Document</label>
                            <input type="file" name="pdf" accept="application/pdf" required>
                        </div>
                        <div>
                            <label style="font-size:13px; font-weight:600; color:#475569;">Summary Description</label>
                            <textarea name="description" placeholder="Brief abstract..."></textarea>
                        </div>
                    </div>
                    <button type="submit" name="upload" class="submit-btn">Upload Note</button>
                </form>
            </div>

            <!-- SECTION 4: DOCUMENT REGISTRY TABLE -->
            <div class="registry-panel">
                <div class="registry-title">Active Document Matrix</div>
                <table class="management-table">
                    <thead>
                        <tr>
                            <th>Chapter</th>
                            <th>Note Title</th>
                            <th>Description</th>
                            <th>PDF</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($notes_query) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($notes_query)) { ?>
                                <tr>
                                    <td><span class="chapter-tag"><?php echo htmlspecialchars($row['chapter_name'] ?? 'Unassigned'); ?></span></td>
                                    <td>
                                        <form method="POST" class="inline-edit-form">
                                            <input type="hidden" name="note_id" value="<?php echo $row['id']; ?>">
                                            <input type="text" name="new_title" value="<?php echo htmlspecialchars($row['title']); ?>" class="inline-input" required>
                                            <button type="submit" name="update_title" class="save-action-btn">Save</button>
                                        </form>
                                    </td>
                                    <td style="color:#64748b; font-size:13px;"><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td>
                                        <a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" style="color:#2563eb;">View PDF</a>
                                    </td>
                                    <td style="text-align: center;">
                                        <form method="POST" onsubmit="return confirm('Delete this note permanently?');">
                                            <input type="hidden" name="note_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="delete_note" class="delete-action-btn">Delete Note</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #94a3b8; padding: 30px;">No notes found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>