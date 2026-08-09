<?php
include("../includes/db.php");
include("../includes/header.php");
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND RESPONSIFAL MARGINS ── */
html, body {
    max-width: 100%;
    overflow-x: hidden;
}

.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    min-height: calc(100vh - 60px);
    background-color: #f1f5f9;
    box-sizing: border-box;
    padding-left: 100px; /* Sidebar width offset matching first file */
}

.content {
    flex: 1;
    padding: 40px 20px;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
}

/* ── CENTRAL CONTENT PANEL ── */
.materials-box {
    max-width: 1100px;
    margin: 0 auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0px 10px 30px rgba(15, 23, 42, 0.06);
    box-sizing: border-box;
    width: 100%;
}

/* ── HEADER STYLING ── */
.materials-header {
    text-align: center;
    margin-bottom: 35px;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 25px;
}

.materials-header h2 {
    font-size: 28px;
    color: #0f172a;
    margin: 0 0 10px 0;
    font-weight: 700;
}

.materials-header p {
    font-size: 15px;
    color: #64748b;
    margin: 0;
}

/* ── NAVIGATIONAL LINK TABS ── */
.tab-navigation {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 40px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 20px;
    flex-wrap: wrap;
    width: 100%;
    box-sizing: border-box;
}

.tab-link-btn {
    width: 200px;
    padding: 14px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 10px;
    text-decoration: none;
    cursor: pointer;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.2s ease-in-out;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    box-sizing: border-box;
    text-align: center;
}

.notes-tab-btn { background: #1e293b; }
.video-tab-btn { background: #2563eb; }

.tab-link-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.15);
    opacity: 0.95;
}

/* ── LAYOUT DISPLAY SECTIONS ── */
.section-title {
    font-size: 20px;
    color: #1e293b;
    border-left: 5px solid #2563eb;
    padding-left: 12px;
    margin: 35px 0 20px 0;
    font-weight: 600;
    text-align: left;
}

.chapter-accordion {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    margin-bottom: 15px;
    overflow: hidden;
    text-align: left;
    max-width: 100%;
    box-sizing: border-box;
}

.chapter-header {
    background: #f8fafc;
    padding: 16px 20px;
    font-size: 16px;
    font-weight: 600;
    color: #0f172a;
    border-bottom: 1px solid #e2e8f0;
}

.chapter-body {
    padding: 20px;
    background: #ffffff;
}

.chapter-body p {
    font-size: 14px;
    color: #64748b;
    margin: 0;
    line-height: 1.6;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

/* ── LAYOUT MEDIA OVERRIDES ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column;
        padding-left: 0; /* Removing fixed offset for mobile flow */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 25px 15px;
    }
    .materials-box {
        padding: 25px 15px;
    }
    .materials-header h2 {
        font-size: 24px;
    }
    .tab-link-btn {
        width: 100%;
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="materials-box">
            
            <div class="materials-header">
                <h2>Resource Hub</h2>
                <p>Select a pathway below to view specific textbooks, revision notes, or stream video modules</p>
            </div>

            <div class="tab-navigation">
                <a href="notes.php" class="tab-link-btn notes-tab-btn">
                    <i class="fa fa-file-text-o"></i> Go to Study Notes
                </a>
                <a href="videos.php" class="tab-link-btn video-tab-btn">
                    <i class="fa fa-video-camera"></i> Go to Video Lectures
                </a>
            </div>

            <div class="section-title">Welcome to the Material Index</div>
            <div class="chapter-accordion">
                <div class="chapter-header">
                    <span>How to access your study resources</span>
                </div>
                <div class="chapter-body">
                    <p>
                        Click on the <strong>Study Notes</strong> tab above to view and download official PDFs, civil service law books, and practice mock questions. Alternatively, choose <strong>Video Lectures</strong> to view step-by-step surveying field configurations, instrument setup instructions, and calculations.
                    </p>
                </div>
            </div>

        </div>
    </div>

</div>

<?php include("../includes/footer.php"); ?>