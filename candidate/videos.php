<?php
include("../includes/db.php");
include("../includes/header.php");
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Hard safety block keeping components from shifting layout bounds */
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
    min-width: 0; /* Safeguards parental dimensions from bursting on deep rendering levels */
    max-width: 100%;
    box-sizing: border-box;
}

/* ── CENTRAL WINDOW CONTAINER ── */
.video-container {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    box-sizing: border-box;
}

/* ── BRAND YOUTUBE ADVERT CARD ── */
.channel-promo-banner {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: #ffffff;
    padding: 30px;
    border-radius: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.1);
    box-sizing: border-box;
}

.promo-text {
    min-width: 0; /* Prevents text overflow inside the flex container */
}

.promo-text h2 {
    font-size: 24px;
    margin: 0 0 8px 0;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.promo-text p {
    color: #94a3b8;
    margin: 0;
    font-size: 14px;
}

.promo-action {
    flex-shrink: 0;
}

.promo-action a {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 24px;
    background: #ef4444;
    color: #ffffff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    transition: all 0.2s ease-in-out;
    box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    white-space: nowrap;
}

.promo-action a:hover {
    background: #dc2626;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
}

/* ── SYSTEM GRID SETUP ── */
.section-heading {
    font-size: 18px;
    color: #1e293b;
    font-weight: 600;
    margin-bottom: 20px;
    text-align: left;
}

.video-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
}

/* ── MEDIA CARDS ── */
.video-card {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0px 4px 15px rgba(15, 23, 42, 0.03);
    border: 1px solid #e2e8f0;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}

.video-card:hover {
    transform: translateY(-4px);
    box-shadow: 0px 12px 25px rgba(15, 23, 42, 0.08);
    border-color: #cbd5e1;
}

/* Thumbnail Area with Aspect Lock */
.thumbnail-wrapper {
    position: relative;
    width: 100%;
    padding-top: 56.25%; /* 16:9 Aspect Ratio */
    background: #000;
    overflow: hidden;
}

.thumbnail-wrapper img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.video-card:hover .thumbnail-wrapper img {
    transform: scale(1.05);
}

/* Video info details */
.video-info {
    padding: 16px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    min-width: 0;
}

.video-title {
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.5;
    margin-bottom: 15px;
    flex-grow: 1;
    text-align: left;
    word-wrap: break-word; /* Safeguards titles from clipping layout columns */
}

.watch-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    padding: 10px;
    background: #2563eb;
    color: #ffffff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    border-radius: 6px;
    transition: background 0.2s;
    box-sizing: border-box;
    white-space: nowrap;
}

.watch-btn:hover {
    background: #1d4ed8;
}

/* ── LAYOUT SCREEN BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Collapses sidebar grid nicely on multi-tier mobile monitors */
    }
}

@media (max-width: 768px) {
    .content {
        padding: 20px 12px;
    }
    .channel-promo-banner {
        flex-direction: column;
        text-align: center;
        gap: 20px;
        padding: 24px;
    }
    .promo-action {
        width: 100%;
    }
    .promo-action a {
        width: 100%;
        justify-content: center;
    }
    .video-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); /* Optimizes card fit for smaller viewports */
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="video-container">

            <!-- PREMIUM BRAND PROMO BANNER -->
            <div class="channel-promo-banner">
                <div class="promo-text">
                    <h2>Official Video Tutorials</h2>
                    <p>Stream interactive video walkthroughs covering surveying metrics and field layouts</p>
                </div>
                <div class="promo-action">
                    <a href="https://www.youtube.com/@specialhandbookamin" target="_blank">
                        <i class="fa fa-youtube-play"></i> Subscribe to Channel
                    </a>
                </div>
            </div>

            <div class="section-heading">Featured Video Modules (Shorts & Lessons)</div>

            <!-- VIDEO GRID -->
            <div class="video-grid">

                <!-- VIDEO 1 -->
                <div class="video-card">
                    <div class="thumbnail-wrapper">
                        <img src="https://img.youtube.com/vi/l6jaSj4fdWM/hqdefault.jpg" alt="Tutorial Video Cover">
                    </div>
                    <div class="video-info">
                        <div class="video-title">Surveying Foundations & Compass Configuration</div>
                        <a href="https://youtube.com/shorts/l6jaSj4fdWM" class="watch-btn" target="_blank">
                            <i class="fa fa-play"></i> Watch Video
                        </a>
                    </div>
                </div>

                <!-- VIDEO 2 -->
                <div class="video-card">
                    <div class="thumbnail-wrapper">
                        <img src="https://img.youtube.com/vi/z6wPBX2DjAA/hqdefault.jpg" alt="Tutorial Video Cover">
                    </div>
                    <div class="video-info">
                        <div class="video-title">Cadastral Record Management Rules & Legislation</div>
                        <a href="https://youtube.com/shorts/z6wPBX2DjAA" class="watch-btn" target="_blank">
                            <i class="fa fa-play"></i> Watch Video
                        </a>
                    </div>
                </div>

                <!-- VIDEO 3 -->
                <div class="video-card">
                    <div class="thumbnail-wrapper">
                        <img src="https://img.youtube.com/vi/wGPfVrw1L14/hqdefault.jpg" alt="Tutorial Video Cover">
                    </div>
                    <div class="video-info">
                        <div class="video-title">Total Station Operation, Error Controls & Fine Tuning</div>
                        <a href="https://youtube.com/shorts/wGPfVrw1L14" class="watch-btn" target="_blank">
                            <i class="fa fa-play"></i> Watch Video
                        </a>
                    </div>
                </div>

                <!-- VIDEO 4 -->
                <div class="video-card">
                    <div class="thumbnail-wrapper">
                        <img src="https://img.youtube.com/vi/bA0lopIX_Ts/hqdefault.jpg" alt="Tutorial Video Cover">
                    </div>
                    <div class="video-info">
                        <div class="video-title">Triangulation Book Analysis & Map Scale Computations</div>
                        <a href="https://youtube.com/shorts/bA0lopIX_Ts" class="watch-btn" target="_blank">
                            <i class="fa fa-play"></i> Watch Video
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

<?php include("../includes/footer.php"); ?>