<?php
session_start();
include("../includes/db.php");

// 1. Access Guard: Allow both 'admin' and 'super admin'
$session_role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';
if (!isset($_SESSION['user_id']) || ($session_role !== 'admin' && $session_role !== 'super admin')) {
    header("Location: ../candidate/login.php");
    exit;
}

$message = "";
$msg_class = "";

// 2. Handle Role Update Form Submission
if (isset($_POST['update_role'])) {
    $target_user_id = mysqli_real_escape_string($conn, $_POST['target_user_id']);
    $new_role = strtolower(trim(mysqli_real_escape_string($conn, $_POST['new_role'])));

    // Prevent administrators from trapping or stripping their own access loops
    if ($target_user_id == $_SESSION['user_id'] && $new_role !== 'admin' && $new_role !== 'super admin') {
        $message = "Security Warning: You cannot strip away your own Administrator privileges.";
        $msg_class = "error";
    } else {
        // Execute the direct update
        $update_query = "UPDATE users SET role='$new_role' WHERE id='$target_user_id'";
        
        if (mysqli_query($conn, $update_query)) {
            
            // DIAGNOSTIC VERIFICATION CHECK: Read back exactly what MySQL stored
            $verify_res = mysqli_query($conn, "SELECT role FROM users WHERE id='$target_user_id'");
            $verify_row = mysqli_fetch_assoc($verify_res);
            $actual_saved_role = isset($verify_row['role']) ? strtolower(trim($verify_row['role'])) : '';

            if ($actual_saved_role === $new_role) {
                $message = "User privileges adjusted to '" . ucfirst($new_role) . "' successfully!";
                $msg_class = "success";
            } else {
                // If this triggers, your SQL saved successfully but the database changed the text or rejected it!
                $message = "Database Warning: Submitted role was '{$new_role}', but the database changed it to '{$actual_saved_role}'. Please run the ALTER TABLE SQL patch step.";
                $msg_class = "error";
            }
            
        } else {
            $message = "Database execution error. Please try again.";
            $msg_class = "error";
        }
    }
}

// 3. Handle Delete User Action
if (isset($_POST['delete_user'])) {
    $target_user_id = mysqli_real_escape_string($conn, $_POST['target_user_id']);

    if ($target_user_id == $_SESSION['user_id']) {
        $message = "Security Warning: You cannot delete your own active account.";
        $msg_class = "error";
    } else {
        $delete_query = "DELETE FROM users WHERE id='$target_user_id'";
        if (mysqli_query($conn, $delete_query)) {
            $message = "User account permanently removed from the system.";
            $msg_class = "success";
        } else {
            $message = "Database execution error. Failed to delete user.";
            $msg_class = "error";
        }
    }
}

// 4. Fetch users sorted alphabetically
$users_result = mysqli_query($conn, "SELECT id, full_name, email, role FROM users ORDER BY full_name ASC");

// Include structural header markup elements 
include("../includes/header.php");
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Global structural lock preventing viewport overflow leaks */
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
    min-width: 0; /* Prevents element scale breakouts inside the flexbox dashboard model */
    max-width: 100%;
    box-sizing: border-box;
}

/* ── CENTRAL PRIVILEGE CONFIGURATION BOX ── */
.management-box {
    width: 100%;
    max-width: 1200px; /* Switched from rigid pixels to flexible max-width setting */
    margin: 0 auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0px 10px 30px rgba(15, 23, 42, 0.06);
    box-sizing: border-box;
}

.management-header {
    margin-bottom: 30px;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 20px;
}

.management-header h2 {
    font-size: 26px;
    color: #0f172a;
    margin: 0 0 10px 0;
    font-weight: 700;
}

.management-header p {
    font-size: 15px;
    color: #64748b;
    margin: 0;
}

/* ── STATUS NOTIFICATION ALERTS ── */
.alert {
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 25px;
    font-size: 14px;
    font-weight: 600;
}
.success { background: #dcfce7; color: #166534; border-left: 5px solid #16a34a; }
.error { background: #fee2e2; color: #b91c1c; border-left: 5px solid #dc2626; }

/* ── OVERFLOW INTERFACE PROTECTION LAYERS ── */
.table-overflow-wrapper {
    width: 100%;
    overflow-x: auto; /* Contains table row spilling safely inside the card block boundaries */
    -webkit-overflow-scrolling: touch;
    box-sizing: border-box;
}

.user-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    text-align: left;
    font-size: 14px;
    min-width: 950px; /* Assures robust data layout readability on minimized browsers */
}

.user-table th {
    background: #f8fafc;
    color: #1e293b;
    font-weight: 600;
    padding: 14px 16px;
    border-bottom: 2px solid #e2e8f0;
}

.user-table td {
    padding: 16px;
    border-bottom: 1px solid #e2e8f0;
    color: #475569;
    vertical-align: middle;
}

.user-table tr:hover {
    background-color: #fafbfc;
}

/* ── DROPDOWNS AND UTILITY FORMS ── */
.action-form-flex {
    margin: 0; 
    display: inline-flex; 
    align-items: center;
    gap: 8px; /* Uniformly tracks margin spacing between form inputs and updates */
}

.role-select {
    padding: 10px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #ffffff;
    font-size: 14px;
    color: #334155;
    outline: none;
    min-width: 130px;
    box-sizing: border-box;
}

.save-btn {
    padding: 10px 16px;
    background: #2563eb;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.2s ease-in-out;
    white-space: nowrap;
}

.save-btn:hover {
    background: #1d4ed8;
}

.delete-btn {
    padding: 10px 16px;
    background: #dc2626;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.2s ease-in-out;
    white-space: nowrap;
}

.delete-btn:hover {
    background: #b91c1c;
}

/* ── SYSTEM AUTHORITY STATUS BADGES ── */
.badge {
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    display: inline-block;
}
.badge-admin { background: #fee2e2; color: #991b1b; }
.badge-manager { background: #fef3c7; color: #92400e; }
.badge-user { background: #e2e8f0; color: #334155; }

/* ── LAYOUT SCREEN BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Shifts layout architecture cleanly into vertical flows */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 20px 10px;
    }
    .management-box {
        padding: 25px 15px;
    }
    .management-header h2 {
        font-size: 21px;
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="management-box">
            
            <div class="management-header">
                <h2>Assign System Roles & User Management</h2>
                <p>Modify privilege tiers or permanently remove registered user profiles from platform domains</p>
            </div>

            <?php if(!empty($message)): ?>
                <div class="alert <?php echo $msg_class; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="table-overflow-wrapper">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email Address</th>
                            <th>Assigned Authority</th>
                            <th>Permission Operations</th>
                            <th>Account Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($users_result)): ?>
                        <?php 
                            // Clean up the string directly inside the loop fetch step
                            $role = strtolower(trim($user['role'])); 
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <?php 
                                if($role === 'admin' || $role === 'super admin') {
                                    echo '<span class="badge badge-admin">Admin</span>';
                                } elseif($role === 'manager' || $role === 'manag') {
                                    echo '<span class="badge badge-manager">Manager</span>';
                                } else {
                                    echo '<span class="badge badge-user">Student</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <form method="POST" class="action-form-flex">
                                    <input type="hidden" name="target_user_id" value="<?php echo $user['id']; ?>">
                                    
                                    <select name="new_role" class="role-select">
                                        <option value="student" <?php if($role === 'student' || $role === 'user' || empty($role)) echo 'selected'; ?>>Student</option>
                                        <option value="manager" <?php if($role === 'manager' || $role === 'manag') echo 'selected'; ?>>Manager</option>
                                        <option value="admin" <?php if($role === 'admin' || $role === 'super admin') echo 'selected'; ?>>Admin</option>
                                    </select>
                                    
                                    <button type="submit" name="update_role" class="save-btn">
                                        Update
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" style="margin: 0;" onsubmit="return confirm('Are you completely sure you want to permanently delete this user account? This choice cannot be undone.');">
                                    <input type="hidden" name="target_user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="delete_user" class="delete-btn">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<?php include("../includes/footer.php"); ?>