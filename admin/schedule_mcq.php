<?php
session_start();
include("../includes/db.php");

$set_id = intval($_GET['id']);

/* =========================
   SCHEDULE EXAM SUBMISSION
========================= */
if (isset($_POST['schedule_exam'])) {

    $start_datetime = mysqli_real_escape_string($conn, $_POST['start_datetime']);
    $end_datetime   = mysqli_real_escape_string($conn, $_POST['end_datetime']);

    $sql = "INSERT INTO active_mcq_exam (set_id, start_datetime, end_datetime)
            VALUES ('$set_id', '$start_datetime', '$end_datetime')";
            
    if (mysqli_query($conn, $sql)) {
        // Redirect directly to questions_bank.php with success flag
        header("Location: questions_bank.php?msg=mcq_scheduled");
        exit();
    }
}

// Include layout headers ONLY after processing potential redirects
include("../includes/header.php");
?>

<style>
/* ── GLOBAL RESPONSIVE RESET ── */
body, html {
    margin: 0;
    padding: 0;
    max-width: 100%;
    overflow-x: hidden;
}

.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

.content {
    flex: 1;
    padding: 20px;
    min-width: 0;
    box-sizing: border-box;
}

.page-box {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
    box-sizing: border-box;
}

.page-box h2 {
    margin-top: 0;
    margin-bottom: 25px;
    color: #1e293b;
    font-size: 24px;
}

/* FORM ELEMENTS GROUPINGS */
.form-row {
    display: flex;
    gap: 20px;
    align-items: flex-end;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.form-group {
    flex: 1;
    min-width: 250px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #334155;
}

.form-group input {
    width: 100%;
    height: 45px;
    padding: 0 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    background: #fff;
    box-sizing: border-box;
}

.form-group input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.15);
}

/* INTERACTION ELEMENT BUTTON */
.btn {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: background 0.2s ease, transform 0.2s ease;
}

.btn:hover {
    background: #1d4ed8;
}

/* ── RESPONSIVE COMPONENT LAYOUT MEDIA QUERY ── */
@media screen and (max-width: 768px) {
    .main-container {
        flex-direction: column;
    }

    .content {
        padding: 15px 10px;
    }

    .page-box {
        padding: 20px 15px;
    }

    .page-box h2 {
        font-size: 20px;
        margin-bottom: 18px;
    }

    .form-row {
        gap: 15px;
        margin-bottom: 20px;
    }

    .form-group {
        min-width: 100%;
    }

    .btn {
        width: 100%;
        text-align: center;
        padding: 14px;
    }
}
</style>

<div class="main-container">

<?php include("../includes/sidebar.php"); ?>

<div class="content">

    <div class="page-box">

        <h2>Schedule MCQ Exam</h2>

        <form method="POST">

            <div class="form-row">

                <div class="form-group">
                    <label>Start Date & Time</label>
                    <input
                        type="datetime-local"
                        name="start_datetime"
                        required>
                </div>

                <div class="form-group">
                    <label>End Date & Time</label>
                    <input
                        type="datetime-local"
                        name="end_datetime"
                        required>
                </div>

            </div>

            <button
                type="submit"
                name="schedule_exam"
                class="btn">
                Schedule Exam
            </button>

        </form>

    </div>

</div>

</div>

<?php include("../includes/footer.php"); ?>