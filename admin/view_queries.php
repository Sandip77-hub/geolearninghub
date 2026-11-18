<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$toast_msg = "";

// Handle Query Deletion & Re-indexing IDs
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    
    // 1. Delete the specific row
    $delete_sql = "DELETE FROM student_queries WHERE id='$delete_id'";
    if(mysqli_query($conn, $delete_sql)){
        
        // 2. Re-sequence IDs starting from 1 sequentially
        mysqli_query($conn, "SET @count = 0;");
        mysqli_query($conn, "UPDATE student_queries SET id = (@count := @count + 1);");
        
        // 3. Reset the AUTO_INCREMENT value based on remaining row count
        $count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM student_queries");
        $row_count = mysqli_fetch_assoc($count_res)['total'];
        $next_auto_inc = $row_count + 1;
        
        mysqli_query($conn, "ALTER TABLE student_queries AUTO_INCREMENT = $next_auto_inc;");

        $toast_msg = "Query deleted and IDs successfully re-indexed!";
    }
}

// Handle Status Updates and Admin Replies
if(isset($_POST['update_query'])){
    $query_id = intval($_POST['query_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $admin_reply = mysqli_real_escape_string($conn, $_POST['admin_reply']);

    $update_sql = "UPDATE student_queries 
                   SET status='$status', admin_reply='$admin_reply' 
                   WHERE id='$query_id'";
    if(mysqli_query($conn, $update_sql)){
        $toast_msg = "Query updated successfully!";
    }
}

// Fetch all student queries in ASCENDING order (Oldest/ID 1 first)
$queries_result = mysqli_query($conn, "SELECT * FROM student_queries ORDER BY id ASC");

include("../includes/header.php");
?>

<style>
html, body {
    max-width: 100%;
    overflow-x: hidden;
}

.main-container {
    display: flex;
    min-height: calc(100vh - 60px);
}

.content {
    flex: 1;
    padding: 20px;
    background-color: #f8fafc;
}

.queries-card {
    width: 100%;
    max-width: 1150px;
    margin: 20px auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    padding: 25px;
}

.queries-card h2 {
    margin: 0 0 20px 0;
    color: #1e293b;
    font-size: 24px;
}

.table-responsive { overflow-x: auto; }

.query-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.query-table th, .query-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
    vertical-align: top;
}

.query-table th {
    background: #f1f5f9;
    color: #334155;
    font-weight: 600;
}

.query-table tr:hover { background: #f8fafc; }

.badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
}

.badge-open { background: #fef3c7; color: #92400e; }
.badge-in-progress { background: #dbeafe; color: #1e40af; }
.badge-resolved { background: #dcfce7; color: #166534; }

.reply-form {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.reply-form textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 13px;
    resize: vertical;
    box-sizing: border-box;
}

.reply-form select {
    padding: 6px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 13px;
}

.action-buttons {
    display: flex;
    gap: 6px;
    align-items: center;
}

.update-btn {
    background: #2563eb;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    cursor: pointer;
    font-weight: bold;
}
.update-btn:hover { background: #1d4ed8; }

.delete-btn {
    background: #dc2626;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    cursor: pointer;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
}
.delete-btn:hover { background: #b91c1c; }

.alert-success {
    background: #dcfce7;
    color: #166534;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}
</style>

<div class="main-container">
    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="queries-card">
            <h2><i class="fa-solid fa-headset"></i> Student Queries & Issues</h2>

            <?php if(!empty($toast_msg)): ?>
                <div class="alert-success"><?php echo htmlspecialchars($toast_msg); ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="query-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Problem / Issue</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action / Reply</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($queries_result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($queries_result)): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['student_name']); ?></strong></td>
                                    <td style="max-width: 280px;"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                                    <td>
                                        <?php 
                                            $status = $row['status'] ?? 'Open';
                                            $badgeClass = 'badge-open';
                                            if($status === 'In Progress') $badgeClass = 'badge-in-progress';
                                            if($status === 'Resolved') $badgeClass = 'badge-resolved';
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($status); ?></span>
                                    </td>
                                    <td><small><?php echo date("M d, Y h:i A", strtotime($row['created_at'])); ?></small></td>
                                    <td>
                                        <form method="POST" action="" class="reply-form">
                                            <input type="hidden" name="query_id" value="<?php echo $row['id']; ?>">
                                            
                                            <select name="status">
                                                <option value="Open" <?php if($status == 'Open') echo 'selected'; ?>>Open</option>
                                                <option value="In Progress" <?php if($status == 'In Progress') echo 'selected'; ?>>In Progress</option>
                                                <option value="Resolved" <?php if($status == 'Resolved') echo 'selected'; ?>>Resolved</option>
                                            </select>

                                            <textarea name="admin_reply" placeholder="Admin response..."><?php echo htmlspecialchars($row['admin_reply'] ?? ''); ?></textarea>

                                            <div class="action-buttons">
                                                <button type="submit" name="update_query" class="update-btn">Save</button>
                                                <a href="view_queries.php?delete_id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this query?');">Delete</a>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center; color:#64748b;">No issues found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>