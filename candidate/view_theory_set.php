<?php
include("../includes/db.php");
include("../includes/header.php");

$set_id = intval($_GET['id'] ?? 0);

$set = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT *
    FROM theory_question_sets
    WHERE id='$set_id'
    ")
);

if(!$set){
    die("Set not found");
}

$questions = mysqli_query($conn,"
SELECT tq.*
FROM theory_set_questions ts
INNER JOIN theory_questions tq
ON ts.question_id = tq.id
WHERE ts.set_id='$set_id'
ORDER BY tq.id ASC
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

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn{
    padding:10px 15px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.question-card{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    padding:20px;
    margin-bottom:15px;
    border-radius:10px;
}

.question-no{
    font-weight:bold;
    color:#1e293b;
}

.marks{
    color:#2563eb;
    font-weight:bold;
}

</style>

<div class="main-container">

<?php include("../includes/sidebar.php"); ?>

<div class="content">

<div class="page-box">

<div class="top-bar">

<div>
    <h2>
        Theory Question Set:
        <?php echo htmlspecialchars($set['set_name']); ?>
    </h2>
</div>

<!-- <a href="../candidate/questions_bank.php" class="btn">
    Back
</a> -->

</div>

<?php
$i = 1;

while($row = mysqli_fetch_assoc($questions)){
?>

<div class="question-card">

<div class="question-no">
    Question <?php echo $i++; ?>
</div>

<br>

<div>
    <?php echo nl2br(htmlspecialchars($row['question'])); ?>
</div>

<br>

<div class="marks">
    Marks: <?php echo $row['marks']; ?>
</div>

</div>

<?php } ?>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>