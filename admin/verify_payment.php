<?php
include("../includes/db.php");
include("../includes/header.php");
$toast = "";

/* =========================
   VERIFY
========================= */
if(isset($_GET['verify'])){

    $id = intval($_GET['verify']);

    mysqli_query($conn,"
        UPDATE payment_verification
        SET status='Approved'
        WHERE id='$id'
    ");

    $toast = "Payment Verified Successfully";
}

/* =========================
   REJECT
========================= */
if(isset($_GET['reject'])){

    $id = intval($_GET['reject']);

    mysqli_query($conn,"
        UPDATE payment_verification
        SET status='Rejected'
        WHERE id='$id'
    ");

    $toast = "Payment Rejected Successfully";
}
/* =========================
   DELETE
========================= */
if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysqli_query($conn,"
        DELETE FROM payment_verification
        WHERE id='$id'
    ");

    $toast = "Record Deleted Successfully";
}

/* =========================
   FILTER
========================= */
$status_filter = $_GET['status'] ?? 'all';

$where = "";

if($status_filter == "Pending"){
    $where = "WHERE status='Pending'";
}
elseif($status_filter == "Approved"){
    $where = "WHERE status='Approved'";
}
elseif($status_filter == "Rejected"){
    $where = "WHERE status='Rejected'";
}

/* =========================
   PAGINATION
========================= */
$limit = 20;

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

/* =========================
   TOTAL RECORDS
========================= */
$count_query = mysqli_query($conn,"
    SELECT COUNT(*) AS total
    FROM payment_verification
    $where
");

$count_row = mysqli_fetch_assoc($count_query);

$total_records = $count_row['total'];

$total_pages = ceil($total_records / $limit);

/* =========================
   DATA
========================= */
$result = mysqli_query($conn,"
    SELECT *
    FROM payment_verification
    $where
    ORDER BY submitted_at ASC
    LIMIT $start,$limit
");
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Global safety wall preventing outer viewport horizontal breaks */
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
    min-width: 0; /* Prevents element scaling bursts inside flexbox parent */
    max-width: 100%;
    box-sizing: border-box;
}

.page-box {
    width: 100%;
    max-width: 1100px; /* Switched from static width to fluid max-width rule */
    margin: 20px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
    box-sizing: border-box;
}

.page-box h2 {
    margin-bottom: 20px;
    font-size: 24px;
    color: #0f172a;
}

/* ── FILTER UTILITIES ── */
.filter-box {
    margin-bottom: 20px;
    display: flex;
    gap: 8px;
    flex-wrap: wrap; /* Enables functional vertical wrapping on smartphone views */
}

/* ── DATA WRAPPER PROTECTION GRID ── */
.table-overflow-wrapper {
    width: 100%;
    overflow-x: auto; /* Restricts dense row overflows safely inside table card wrapper */
    -webkit-overflow-scrolling: touch;
    box-sizing: border-box;
    margin-bottom: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px; /* Forces readable row spacing when viewed on micro displays */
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

/* Status Typography Markers */
.status-pending { color: #f59e0b; font-weight: bold; }
.status-approved { color: #16a34a; font-weight: bold; }
.status-rejected { color: #dc2626; font-weight: bold; }

/* Dynamic Interactivity Handles */
.btn {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    display: inline-block;
    margin: 2px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s ease;
    white-space: nowrap;
}

.verify-btn { background: #16a34a; }
.verify-btn:hover { background: #15803d; }

.reject-btn { background: #dc2626; }
.reject-btn:hover { background: #b91c1c; }

.view-btn { background: #2563eb; }
.view-btn:hover { background: #1d4ed8; }

.pending-btn { background: #f59e0b; }
.pending-btn:hover { background: #d97706; }

.delete-btn { background: #ef4444; }
.delete-btn:hover { background: #dc2626; }

/* ── PAGINATION SYSTEM ── */
.pagination {
    text-align: center;
    margin-top: 25px;
    display: flex;
    justify-content: center;
    gap: 6px;
    flex-wrap: wrap;
}

.pagination a {
    padding: 8px 14px;
    background: #2563eb;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    display: inline-block;
    font-size: 14px;
    transition: background 0.15s ease;
}

.pagination a:hover {
    background: #1d4ed8;
}

/* ── TOAST MESSAGES ── */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #16a34a;
    color: white;
    padding: 12px 18px;
    border-radius: 8px;
    font-weight: bold;
    z-index: 9999;
    box-shadow: 0 5px 15px rgba(0,0,0,.2);
}

/* ── MEDIA OVERRIDE BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Standard layout alignment drop for tablet sizes */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 15px 10px;
    }
    .page-box {
        padding: 20px 12px;
        margin: 10px auto;
    }
    .page-box h2 {
        font-size: 20px;
        margin-bottom: 15px;
    }
    .filter-box {
        gap: 4px;
    }
    .filter-box .btn {
        flex: 1;
        min-width: 100px;
        text-align: center;
        padding: 10px 8px;
    }
}
</style>

<div class="main-container">

<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="page-box">

<h2>Payment Verification</h2>

<div class="filter-box">
    <a class="btn view-btn" href="?status=all">All</a>
    <a class="btn pending-btn" href="?status=Pending">Pending</a>
    <a class="btn verify-btn" href="?status=Approved">Verified</a>
    <a class="btn reject-btn" href="?status=Rejected">Rejected</a>
</div>

<div class="table-overflow-wrapper">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Transaction ID</th>
                <th>Screenshot</th>
                <th>Status</th>
                <th>Action</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['transaction_id']); ?></td>
                <td>
                    <?php if(!empty($row['payment_photo'])){ ?>
                        <a class="btn view-btn" href="../uploads/payments/<?php echo $row['payment_photo']; ?>" target="_blank">View</a>
                    <?php } else { ?>
                        No File
                    <?php } ?>
                </td>
                <td>
                    <?php
                    if($row['status']=="Pending"){
                        echo "<span class='status-pending'>Pending</span>";
                    }
                    elseif($row['status']=="Approved"){
                        echo "<span class='status-approved'>Approved</span>";
                    }
                    else{
                        echo "<span class='status-rejected'>Rejected</span>";
                    }
                    ?>
                </td>
                <td>
                    <?php if($row['status']=="Pending"){ ?>
                        <a class="btn verify-btn" href="?verify=<?php echo $row['id']; ?>&status=<?php echo $status_filter; ?>">Verify</a>
                        <a class="btn reject-btn" href="?reject=<?php echo $row['id']; ?>&status=<?php echo $status_filter; ?>">Reject</a>
                    <?php } elseif($row['status']=="Rejected"){ ?>
                        <a class="btn verify-btn" href="?verify=<?php echo $row['id']; ?>&status=<?php echo $status_filter; ?>">Verify</a>
                    <?php } elseif($row['status']=="Approved"){ ?>
                        <a class="btn reject-btn" href="?reject=<?php echo $row['id']; ?>&status=<?php echo $status_filter; ?>">Reject</a>
                    <?php } ?>
                </td>
                <td>
                    <a class="btn delete-btn" href="?delete=<?php echo $row['id']; ?>&status=<?php echo $status_filter; ?>" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<div class="pagination">
    <?php for($i=1; $i<=$total_pages; $i++){ ?>
        <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>"><?php echo $i; ?></a>
    <?php } ?>
</div>

</div>

</div>

</div>

<?php if(!empty($toast)): ?>
    <div id="toast" class="toast">
        <?php echo $toast; ?>
    </div>
<?php endif; ?>

<script>
const toast = document.getElementById("toast");
if(toast){
    setTimeout(function(){
        toast.style.opacity = "0";
        toast.style.transition = "opacity 0.3s ease";
        setTimeout(function(){
            toast.style.display = "none";
        }, 3000);
    }, 2000);
}
</script>

<?php include("../includes/footer.php"); ?>