<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// Include database link framework configuration files
include(__DIR__ . "/../includes/db.php");

// Include structural header template markup elements
include(__DIR__ . "/../includes/header.php");
?>

<style>
/* ── MAIN CORE LAYOUT SYSTEM (ANTI-HORIZONTAL SCROLL SAFETY) ── */
html, body {
    max-width: 100%;
    overflow-x: hidden;
}

.app-viewport {
    display: flex;
    min-height: 100vh;
    background-color: #f8fafc; /* Sleek, neutral light background */
    width: 100%;
    max-width: 100%;
    position: relative;
    box-sizing: border-box;
    padding-left: 100px; /* Sidebar width offset */
}

/* ── OPEN SPACE DEFENSIVE BUFFER WRAPPER ──
   This layout engine offsets the workspace from BOTH fixed components.
   - padding-left (260px) pushes content to the right of your fixed sidebar.
   - padding-top (70px) drops content below your fixed top header bar.
*/
.workspace-wrapper {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding-left: 260px; /* Width of the sidebar */
    padding-top: 70px;   /* Height of the fixed top header */
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

.dashboard-workspace {
    flex: 1;
    padding: 40px;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

/* ── HEADER CONTENT BRANDING ZONE ── */
.page-title-section {
    margin-bottom: 40px;
    max-width: 100%;
    box-sizing: border-box;
}

.page-title-section h1 {
    font-size: 28px;
    color: #0f172a;
    margin: 0 0 8px 0;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.page-title-section p {
    font-size: 15px;
    color: #64748b;
    margin: 0;
    word-wrap: break-word;
}

/* ── DOUBLE CARD DOCK SELECTION GRID ── */
.hub-navigation-grid {
    display: grid;
    /* Reduced minmax check-point from 320px to 260px to naturally fit compact screens */
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 30px;
    max-width: 950px;
    width: 100%;
    box-sizing: border-box;
}

/* ── INTERACTIVE ROUTER DECK ACTION LINK CARDS ── */
.hub-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 50px 30px;
    text-decoration: none;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    text-align: center;
    width: 100%;
    box-sizing: border-box;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

/* Hover Dynamics for a modern interactive application feel */
.hub-card:hover {
    transform: translateY(-5px);
    border-color: #2563eb;
    box-shadow: 0 20px 25px -5px rgba(37, 99, 235, 0.1), 0 8px 10px -6px rgba(37, 99, 235, 0.05);
}

/* Icon Containers with a stylized soft-colored background circle */
.hub-icon-wrapper {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
    transition: all 0.25s ease;
    flex-shrink: 0;
}

/* Color thematic splits for distinctive modular isolation */
.syllabus-theme {
    background-color: #eff6ff;
    color: #2563eb;
}

.materials-theme {
    background-color: #f0fdf4;
    color: #16a34a;
}

/* Icon Scale Dynamics */
.hub-icon-wrapper i {
    font-size: 32px;
}

.hub-card:hover .syllabus-theme {
    background-color: #2563eb;
    color: #ffffff;
}

.hub-card:hover .materials-theme {
    background-color: #16a34a;
    color: #ffffff;
}

/* Typography elements within the routing modules */
.hub-card h3 {
    font-size: 20px;
    color: #1e293b;
    margin: 0 0 12px 0;
    font-weight: 600;
}

.hub-card p {
    font-size: 14px;
    color: #64748b;
    margin: 0 0 25px 0;
    line-height: 1.5;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

/* Action button micro-interactions */
.hub-action-arrow {
    font-size: 14px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: gap 0.2s ease;
}

.syllabus-theme-text { color: #2563eb; }
.materials-theme-text { color: #16a34a; }

.hub-card:hover .hub-action-arrow {
    gap: 12px; /* Pulls arrow forward slightly on card hover */
}

@media (max-width: 992px) {
    .app-viewport {
        flex-direction: column;
        padding-left: 0;   /* ← add this */
    }
    .workspace-wrapper {
        padding-left: 0;
        padding-top: 20px;
    }
}

@media (max-width: 768px) {
    .dashboard-workspace {
        padding: 25px 15px;
    }
    .page-title-section {
        margin-bottom: 25px;
    }
    .page-title-section h1 {
        font-size: 23px;
    }
    .hub-navigation-grid {
        gap: 20px;
    }
    .hub-card {
        padding: 35px 20px;
    }
}
</style>

<div class="app-viewport">

    <?php include(__DIR__ . "/../includes/sidebar.php"); ?>

    <div class="workspace-wrapper">
        
        <main class="dashboard-workspace">
            
            <div class="page-title-section">
                <h1>Academic & Syllabus Hub</h1>
                <p>Access official preparation structures, subject breakdowns, and expert-vetted learning content</p>
            </div>

            <div class="hub-navigation-grid">
                
                <a href="syllabus.php" class="hub-card">
                    <div class="hub-icon-wrapper syllabus-theme">
                        <i class="fa-solid fa-scroll"></i>
                    </div>
                    <h3>Syllabus Breakdown</h3>
                    <p>Analyze official curriculum chapters, scoring weights, and public commission evaluation metrics.</p>
                    <div class="hub-action-arrow syllabus-theme-text">
                        Explore Syllabus <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>

                <a href="materials.php" class="hub-card">
                    <div class="hub-icon-wrapper materials-theme">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>
                    <h3>Study Materials</h3>
                    <p>Download comprehensive textbook references, short revision notes, and exam-ready PDF assets.</p>
                    <div class="hub-action-arrow materials-theme-text">
                        Access Materials <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </a>

            </div>

        </main>

    </div>

</div>

<?php 
// Render global platform closing footer structural tags
include(__DIR__ . "/../includes/footer.php"); 
?>