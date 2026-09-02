<?php
include("../includes/db.php");
include("../includes/header.php");

// Fetch chapters excluding 'General / Unassigned'
$chapters_query = mysqli_query($conn, "SELECT * FROM chapters WHERE LOWER(chapter_name) NOT LIKE '%general%' AND LOWER(chapter_name) NOT LIKE '%unassigned%' ORDER BY id ASC");
?>

<style>
/* ── CHAPTER CARDS GRID ── */
.chapter-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.chapter-card-box {
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    text-align: center;
}

.chapter-card-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    border-color: #2563eb;
}

.chapter-card-box.active {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}

.chapter-img-wrapper {
    height: 140px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.chapter-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.chapter-img-wrapper i {
    font-size: 48px;
    color: #94a3b8;
}

.chapter-title-box {
    padding: 14px 10px;
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
}

/* ── CHAPTER CONTENT SECTION ── */
.chapter-content-panel {
    display: none; /* Hidden by default */
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 24px;
    margin-top: 10px;
}

.chapter-content-panel.active {
    display: block; /* Visible when clicked */
}

.chapter-panel-header {
    font-size: 20px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f1f5f9;
}

/* Helper message when no chapter is selected */
.no-selection-msg {
    text-align: center;
    padding: 40px;
    background: #ffffff;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    color: #64748b;
    font-size: 15px;
}
/* ── NOTE CARDS STYLING ── */
.note-card {
    display: flex;
    align-items: center;
    gap: 16px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 14px;
    transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.note-card:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.note-icon-frame {
    width: 48px;
    height: 48px;
    min-width: 48px;
    background: #fee2e2;
    color: #dc2626;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.note-details {
    flex: 1;
    min-width: 0;
}

.note-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
}

.meta-badge {
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 4px;
    background: #e2e8f0;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.meta-badge.pdf {
    background: #dbeafe;
    color: #1e40af;
}

.note-title {
    font-size: 16px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.note-desc {
    font-size: 13px;
    color: #64748b;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.view-action {
    margin-left: auto;
}

.view-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    background: #2563eb;
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    border-radius: 6px;
    text-decoration: none;
    transition: background-color 0.2s ease;
    white-space: nowrap;
}

.view-btn:hover {
    background: #1d4ed8;
    color: #ffffff;
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .note-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .view-action {
        margin-left: 0;
        width: 100%;
    }

    .view-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="main-container">
    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="notes-container">

            <div class="page-header">
                <h2>Study Notes & Reference Sheets</h2>
                <p>Click on a chapter card below to view its notes and documents.</p>
            </div>

            <?php if (mysqli_num_rows($chapters_query) > 0): ?>
                <!-- Chapter Cards Grid -->
                <div class="chapter-cards-grid">
                    <?php while ($ch = mysqli_fetch_assoc($chapters_query)): 
                        $card_id = "chapter_panel_" . $ch['id'];
                    ?>
                        <div class="chapter-card-box" onclick="selectChapter(this, '<?php echo $card_id; ?>')">
                            <div class="chapter-img-wrapper">
                                <?php if (!empty($ch['image_path']) && file_exists($ch['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($ch['image_path']); ?>" alt="<?php echo htmlspecialchars($ch['chapter_name']); ?>">
                                <?php else: ?>
                                    <i class="fa fa-folder-open"></i>
                                <?php endif; ?>
                            </div>
                            <div class="chapter-title-box">
                                <?php echo htmlspecialchars($ch['chapter_name']); ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Default Helper Message -->
                <div id="select_prompt_msg" class="no-selection-msg">
                    <i class="fa fa-arrow-up" style="margin-bottom: 8px; font-size: 20px;"></i>
                    <p style="margin: 0;">Select any chapter card above to reveal its contents.</p>
                </div>

                <!-- Notes Content per Chapter (Hidden initial state) -->
                <?php 
                mysqli_data_seek($chapters_query, 0);
                while ($ch = mysqli_fetch_assoc($chapters_query)): 
                    $card_id = "chapter_panel_" . $ch['id'];
                    $chapter_id = $ch['id'];
                    $notes = mysqli_query($conn, "SELECT * FROM notes WHERE chapter_id = $chapter_id ORDER BY id ASC");
                ?>
                    <div id="<?php echo $card_id; ?>" class="chapter-content-panel">
                        <div class="chapter-panel-header">
                            <?php echo htmlspecialchars($ch['chapter_name']); ?> - Notes
                        </div>

                        <?php if (mysqli_num_rows($notes) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($notes)): ?>
                                <div class="note-card">
                                    <div class="note-icon-frame">
                                        <i class="fa fa-file-pdf-o"></i>
                                    </div>
                                    <div class="note-details">
                                        <div class="note-meta">
                                            <span class="meta-badge pdf">E-Book</span>
                                            <span class="meta-badge">Protected Access</span>
                                        </div>
                                        <div class="note-title"><?php echo htmlspecialchars($row['title']); ?></div>
                                        <div class="note-desc"><?php echo htmlspecialchars($row['description']); ?></div>
                                    </div>
                                    <div class="view-action">
                                        <a class="view-btn" href="../candidate/view_note.php?id=<?php echo urlencode($row['id']); ?>" target="_blank">
                                            <i class="fa fa-eye"></i> View Notes
                                        </a>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p style="color: #64748b;">No notes uploaded for this chapter yet.</p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>

            <?php else: ?>
                <p>No chapters available.</p>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
function selectChapter(cardElem, panelId) {
    // Hide default helper message
    const promptMsg = document.getElementById("select_prompt_msg");
    if (promptMsg) {
        promptMsg.style.display = "none";
    }

    // Hide all chapter content panels
    const panels = document.getElementsByClassName("chapter-content-panel");
    for (let i = 0; i < panels.length; i++) {
        panels[i].classList.remove("active");
    }

    // Remove active highlight from all cards
    const cards = document.getElementsByClassName("chapter-card-box");
    for (let i = 0; i < cards.length; i++) {
        cards[i].classList.remove("active");
    }

    // Show selected panel & add active outline to card
    document.getElementById(panelId).classList.add("active");
    cardElem.classList.add("active");
}
</script>

<?php include("../includes/footer.php"); ?>