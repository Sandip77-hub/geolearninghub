<?php
session_start();
include("../includes/db.php");
// Send API responses headers
header('Content-Type: application/json');
if(!isset($_SESSION['user_id'])){
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// ── MODE: "today" (today's exam only) or "previous" (everything before today) ──
$mode = $_GET['mode'] ?? 'today';
if (!in_array($mode, ['today', 'previous'], true)) {
    $mode = 'today';
}

// ── RESULTS RELEASE TIME GATE (Nepal Time, always 9:00 PM / 21:00) ──
// Mirrors the gate on results.php. This stops today's raw data from being
// pulled early even if this endpoint is hit directly, bypassing the UI.
// NOTE: this gate only ever applies to mode=today — previous days' results
// are already public and are never time-locked.
$nepaliTz   = new DateTimeZone('Asia/Kathmandu');
$nowNepal   = new DateTime('now', $nepaliTz);
$todayStr   = $nowNepal->format('Y-m-d');
$unlockTime = new DateTime('today 21:00:00', $nepaliTz);

if ($mode === 'today' && $nowNepal < $unlockTime) {
    echo json_encode([
        'error' => 'locked',
        'message' => 'Results have not been published yet. They will be available at 9:00 PM Nepal Time.',
        'unlock_timestamp_ms' => $unlockTime->getTimestamp() * 1000
    ]);
    exit;
}

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$search = $_GET['search'] ?? '';

$where_clauses = [];

if ($mode === 'today') {
    // Only rows submitted on today's Nepal calendar date.
    // NOTE: this assumes submitted_at is stored in the same timezone the
    // app treats as "Nepal time" (e.g. the DB/server timezone is already
    // Asia/Kathmandu, or submitted_at is written using that timezone).
    // If your DB stores UTC timestamps instead, convert $todayStr's range
    // to UTC before comparing here.
    $where_clauses[] = "DATE(r.submitted_at) = '" . mysqli_real_escape_string($conn, $todayStr) . "'";
} else {
    // "previous" = every exam before today, so today's still-locked data
    // can never leak through this tab even if hit directly.
    $where_clauses[] = "DATE(r.submitted_at) < '" . mysqli_real_escape_string($conn, $todayStr) . "'";

    // Optional extra narrowing within the previous-results set
    if(!empty($from) && !empty($to)){
        $where_clauses[] = "DATE(r.submitted_at) BETWEEN '" . mysqli_real_escape_string($conn, $from) . "' AND '" . mysqli_real_escape_string($conn, $to) . "'";
    }
}

if(!empty($search)){
    $where_clauses[] = "u.full_name LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}

$where = "";
if(count($where_clauses) > 0){
    $where = "WHERE " . implode(" AND ", $where_clauses);
}

/* PAGINATION MATH */
$limit = 50; 
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$count_sql = "SELECT COUNT(*) as total FROM mcq_results r JOIN users u ON r.user_id = u.id $where";
$count_result = mysqli_query($conn, $count_sql);
$total_rows = mysqli_fetch_assoc($count_result)['total'] ?? 0;
$total_pages = ceil($total_rows / $limit);
if($total_pages < 1) $total_pages = 1;
if($page > $total_pages) $page = $total_pages;
$start_rank = $offset + 1;

/* DATA QUERY Extraction */
$sql = "
    SELECT r.score, r.submitted_at, u.full_name
    FROM mcq_results r
    JOIN users u ON r.user_id = u.id
    $where
    ORDER BY r.score DESC, r.submitted_at ASC
    LIMIT $limit OFFSET $offset
";
$result = mysqli_query($conn, $sql);
$records = [];
while($row = mysqli_fetch_assoc($result)){
    $records[] = $row;
}

// Return wrapped JSON Payload
echo json_encode([
    'mode' => $mode,
    'results' => $records,
    'total_pages' => $total_pages,
    'current_page' => $page,
    'start_rank' => $start_rank
]);
exit;