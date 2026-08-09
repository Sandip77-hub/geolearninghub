<?php
include("../includes/db.php");
include("../includes/header.php");

$set_id = intval($_GET['id'] ?? 0);

$set = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT *
    FROM mcq_question_sets
    WHERE id='$set_id'
    ")
);

if(!$set){
    die("Set not found");
}

$questions = mysqli_query($conn,"
SELECT mq.*
FROM mcq_set_questions ms
INNER JOIN mcq_questions mq
ON ms.question_id = mq.id
WHERE ms.set_id='$set_id'
ORDER BY mq.id ASC
");
?>

<style>

.content{
    padding:20px;
}

.page-box{
    width:1200px;
    margin:20px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.btn{
    padding:10px 15px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:#1e293b;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

</style>

<div class="main-container">

<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="page-box">

<h2>
MCQ Question Set:
<?php echo htmlspecialchars($set['set_name']); ?>
</h2>

<!-- <a href="question_bank.php" class="btn">
Back
</a> -->

<table>

<tr>
<th>S.N.</th> <!-- Changed table header from ID to S.N. -->
<th>Question</th>
<th>Correct Answer</th>
</tr>

<?php 
$sn = 1; // 1. Initialize the counter before the while loop starts
while($row=mysqli_fetch_assoc($questions)){ 
?>

<tr>

<td>
<?php echo $sn++; ?> <!-- 2. Echo the current serial number, then increment it for the next loop execution -->
</td>

<td>
<?php echo htmlspecialchars($row['question']); ?>
</td>

<td>
<?php echo $row['correct_option']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>