<?php
include("../includes/db.php");
include("../includes/header.php");

/* =========================
   DELETE SUBMISSION
========================= */
if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    /* optional: also delete file */
    $fileQuery = mysqli_query($conn,"SELECT answer_pdf FROM theory_exam_sessions WHERE id='$id'");
    $fileRow = mysqli_fetch_assoc($fileQuery);

    if(!empty($fileRow['answer_pdf'])){
        $filePath = "../uploads/theory_answers/" . $fileRow['answer_pdf'];
        if(file_exists($filePath)){
            unlink($filePath);
        }
    }

    mysqli_query($conn,"
        DELETE FROM theory_exam_sessions
        WHERE id='$id'
    ");

    echo "<script>
        alert('Deleted successfully');
        window.location='view_answer.php';
    </script>";
    exit;
}

/* =========================
   FETCH DATA
========================= */
$result = mysqli_query($conn,"
SELECT t.*, u.full_name
FROM theory_exam_sessions t
LEFT JOIN users u ON u.id = t.user_id
WHERE t.submitted = 1
ORDER BY t.id ASC
");
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Prevent horizontal drifting of body layout elements */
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
    min-width: 0; /* Prevents long elements from expanding and stretching parents */
    max-width: 100%;
    box-sizing: border-box;
}

.page-box {
    width: 100%;
    max-width: 900px; /* Switched from a fixed width to fluid max-width matching your theme */
    margin: 20px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
    box-sizing: border-box;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 24px;
    color: #0f172a;
}

/* ── OVERFLOW INTERFACE MANAGEMENT ── */
.table-overflow-wrapper {
    width: 100%;
    overflow-x: auto; /* Isolates layout breaks inside the submission data grid */
    -webkit-overflow-scrolling: touch;
    box-sizing: border-box;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px; /* Forces readable table column scaling across small breakpoints */
}

th {
    background: #1e293b;
    color: white;
    padding: 12px;
    font-size: 14px;
    font-weight: 600;
}

td {
    padding: 12px;
    border-bottom: 1px solid #e2e8f0;
    text-align: center;
    font-size: 14px;
    color: #334155;
    vertical-align: middle;
}

/* ── DYNAMIC BUTTON CONTROLS ── */
.btn {
    padding: 8px 14px;
    border-radius: 6px;
    color: white;
    text-decoration: none;
    display: inline-block;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.15s ease, opacity 0.15s ease;
    white-space: nowrap; /* Stops labels from wrapping to multiple lines */
}

.view-btn {
    background: #2563eb;
}
.view-btn:hover {
    background: #1d4ed8;
}

.delete-btn {
    background: #ef4444;
}
.delete-btn:hover {
    background: #dc2626;
}

/* ── LAYOUT SCREEN BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Collapses admin panel gracefully into mobile flows */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 15px 10px;
    }
    .page-box {
        padding: 20px 15px;
        margin: 10px auto;
    }
    h2 {
        font-size: 20px;
        margin-bottom: 15px;
    }
}
</style>

<div class="main-container">

<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="page-box">

<h2>Theory Paper Submissions</h2>

<div class="table-overflow-wrapper">
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">S.N</th>
                <th style="width: 50%; text-align: left; padding-left: 20px;">Name</th>
                <th style="width: 20%;">View PDF</th>
                <th style="width: 20%;">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sn = 1;
        while($row = mysqli_fetch_assoc($result)){
        ?>
            <tr>
                <td><?php echo $sn++; ?></td>
                <td style="text-align: left; padding-left: 20px;">
                    <?php echo htmlspecialchars($row['full_name'] ?? 'Unknown'); ?>
                </td>
                <td>
                    <?php if(!empty($row['answer_pdf'])){ ?>
                        <a class="btn view-btn"
                           target="_blank"
                           href="../uploads/theory_answers/<?php echo $row['answer_pdf']; ?>">
                           View
                        </a>
                    <?php } else { ?>
                        <span style="color: #94a3b8; font-style: italic;">No PDF</span>
                    <?php } ?>
                </td>
                <td>
                    <a class="btn delete-btn"
                       onclick="return confirm('Are you sure you want to delete this?')"
                       href="?delete=<?php echo $row['id']; ?>">
                        Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>