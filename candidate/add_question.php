<?php include("../includes/db.php"); ?>
<?php include("../includes/header.php"); ?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Global hard lock against horizontal window panning */
}

.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    min-height: calc(100vh - 60px);
    background-color: #f1f5f9;
    box-sizing: border-box;
    padding-left: 100px; /* Sidebar width offset */
}

.content {
    flex: 1;
    padding: 40px 20px;
    min-width: 0; /* Prevents long titles or deep elements from distorting the parent flex box */
    max-width: 100%;
    box-sizing: border-box;
}

.content h1 {
    font-size: 28px;
    color: #0f172a;
    margin: 0 0 8px 0;
    font-weight: 700;
}

.content p {
    font-size: 15px;
    color: #64748b;
    margin: 0 0 30px 0;
}

/* ── INTERFACE GRID WRAPPER ── */
.exam-container {
    display: flex;
    gap: 24px;
    flex-wrap: wrap; /* Automatically breaks cards into vertical stacks on narrower screens */
    width: 100%;
    max-width: 1000px;
    box-sizing: border-box;
}

/* ── CARD SELECTION MODULE DECORATIONS ── */
.exam-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 35px 25px;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    flex: 1;
    min-width: 250px; /* Secure break point optimization for compact device layers */
    max-width: 100%;
    box-sizing: border-box;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04);
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.exam-card:hover {
    transform: translateY(-4px);
    border-color: #2563eb;
    box-shadow: 0 12px 20px -3px rgba(37, 99, 235, 0.08);
}

.exam-icon {
    font-size: 32px;
    color: #2563eb;
    background: #eff6ff;
    width: 65px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    margin-bottom: 20px;
    flex-shrink: 0; /* Blocks circle distortion when browser layout compresses */
}

/* Color isolation accents applied to the alternate MCQ component */
.exam-container .exam-card:last-child .exam-icon {
    color: #16a34a;
    background: #f0fdf4;
}

.exam-card:hover .exam-icon {
    background: #2563eb;
    color: #ffffff;
}

.exam-container .exam-card:last-child:hover .exam-icon {
    background: #16a34a;
    color: #ffffff;
}

.exam-title {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 8px;
}

.exam-desc {
    font-size: 14px;
    color: #64748b;
    line-height: 1.4;
}

/* ── RESPONSIVE MEDIA VIEWPORT TARGETS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Shifts layout systematically into row sequences on tablet widths */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 25px 15px;
    }
    .content h1 {
        font-size: 24px;
    }
    .exam-container {
        gap: 16px;
    }
    .exam-card {
        padding: 30px 20px;
        min-width: 100%; /* Dictates fluid full-width blocks on smart phones */
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">

        <h1>Add Questions</h1>

        <p>Select question type to continue</p>

        <div class="exam-container">

            <a href="add_theory_question.php" class="exam-card">

                <div class="exam-icon">
                    <i class="fas fa-file-alt"></i>
                </div>

                <div class="exam-title">Add Theory Question</div>

                <div class="exam-desc">
                    Descriptive / Written questions
                </div>

            </a>

            <a href="add_mcq_question.php" class="exam-card">

                <div class="exam-icon">
                    <i class="fas fa-list-check"></i>
                </div>
                
                <div class="exam-title">Add MCQ Question</div>

                <div class="exam-desc">
                    Multiple choice questions
                </div>

            </a>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>