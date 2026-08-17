<?php
/**
 * Secure Isolated Full-Window Note Workspace
 * 
 * Renders target PDF files inline while maximizing workspace 
 * area and locking developer inspection hooks, selections, print pipelines,
 * and Print Screen clipboard intercepts.
 */

include("../includes/db.php");
include("../includes/header.php");

// Fallback validation intercept
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div style='padding:40px; text-align:center;'><h3>Invalid Request Error</h3><p>No valid asset reference key specified.</p></div>";
    include("../includes/footer.php");
    exit;
}

$note_id = (int)$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM notes WHERE id = $note_id");
$note = mysqli_fetch_assoc($query);

if (!$note) {
    echo "<div style='padding:40px; text-align:center;'><h3>Resource Missing</h3><p>The targeted study item does not exist.</p></div>";
    include("../includes/footer.php");
    exit;
}
?>

<style>
/* ── SCREEN PRINT SPOOLING OBFUSCATION ── */
@media print {
    body, html, .main-container, object, .full-workspace-wrapper {
        display: none !important;
        visibility: hidden !important;
    }
}

/* ── FLUID FULL-SCREEN FRAME INTEGRATION ── */
html, body {
    max-width: 100%;
    overflow-x: hidden;
}

.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    min-height: calc(100vh - 60px); 
    background-color: #0f172a; 
    box-sizing: border-box;
    transition: filter 0.2s ease;
}

/* Anti-snipping tool dynamic blur class */
.blurred-content {
    filter: blur(15px) grayscale(100%);
    pointer-events: none;
}

.content {
    flex: 1;
    min-width: 0;
    max-width: 100%;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    padding: 0 !important; 
}

/* Document frame wrap panel stretching dynamically into absolute height margins */
.full-workspace-wrapper {
    width: 100%;
    flex: 1;
    display: flex;
    flex-direction: column;
    background: #1e293b;
    box-sizing: border-box;
}

/* Context workspace meta panel strip */
.workspace-bar {
    background: #ffffff;
    padding: 12px 20px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.workspace-bar-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.workspace-bar h3 {
    margin: 0;
    font-size: 16px;
    color: #0f172a;
    font-weight: 700;
}

.back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background: #f1f5f9;
    color: #334155;
    text-decoration: none;
    font-size: 14px;
    transition: background 0.2s ease, color 0.2s ease;
    cursor: pointer;
}

.back-btn:hover {
    background: #e2e8f0;
    color: #0f172a;
}

.workspace-badge {
    font-size: 11px;
    font-weight: 600;
    color: #dc2626;
    background: #fef2f2;
    padding: 4px 8px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Bypasses Chrome blocks natively by rendering via object framework elements */
.secure-object-viewer {
    width: 100%;
    flex: 1;
    border: none;
    background: #525659;
}

/* Global Selection Lockdown Utility Class */
.lockdown-context {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column;
    }
    .secure-object-viewer {
        min-height: calc(100vh - 120px);
    }
}
</style>

<div class="main-container lockdown-context" id="mainSecureContainer">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="full-workspace-wrapper">
            
            <!-- Metadata Tracking Ribbon Bar Layout -->
            <div class="workspace-bar">
                <div class="workspace-bar-title">
                    <a href="../candidate/notes.php" class="back-btn" title="Go Back">
                        <i class="fa fa-arrow-left"></i>
                    </a>
                    <h3><i class="fa fa-file-text" style="color: #2563eb; margin-right: 8px;"></i> <?php echo htmlspecialchars($note['title']); ?></h3>
                </div>
                <span class="workspace-badge"><i class="fa fa-lock"></i> Protected View Mode</span>
            </div>

            <!-- Native Object Data Stream Element Container -->
            <object class="secure-object-viewer" 
                    data="<?php echo htmlspecialchars($note['file_path']); ?>#toolbar=0&navpanes=0&scrollbar=1" 
                    type="application/pdf">
                <div style="padding: 30px; color: white; text-align: center;">
                    Unable to view document panel inline. Your browser configuration might lack support for PDF viewing elements.
                </div>
            </object>

        </div>
    </div>

</div>

<!-- Hidden temporary clipboard field for the PrtScn clearing routine -->
<input type="text" id="clipboardShield" value="Screenshots are disabled on this platform!" style="position:fixed; top:-100px; left:-100px; z-index:-999;">

<script>
/**
 * Script Security Layer
 * Employs structural event capture loops to target code inspections, text extractions, copying behaviors, and print screens.
 */
document.addEventListener('DOMContentLoaded', function() {
    
    let secureContainer = document.getElementById('mainSecureContainer');
    let shieldInput = document.getElementById('clipboardShield');

    // Helper utility to explicitly overwrite system clipboard buffers
    function overwriteClipboard() {
        shieldInput.style.display = "block";
        shieldInput.select();
        shieldInput.setSelectionRange(0, 99999); // Mobile compatibility support layer
        
        try {
            document.execCommand('copy');
        } catch (err) {
            // Quiet fail handler if execution parameters drop out
        }
        
        shieldInput.blur();
    }

    // 1. Terminate native right-click context menus across the document workspace
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        return false;
    });

    // 2. Intercept keypress structural configurations (Print Screen, Save, Print, DevTools)
    document.addEventListener('keydown', function(e) {
        
        // Block Native Print Screen Key ("PrintScreen" or Key Code 44)
        if (e.key === "PrintScreen" || e.keyCode === 44) {
            overwriteClipboard();
            alert("Screenshots are strictly disabled on this platform.");
            e.preventDefault();
            return false;
        }

        // Block modern Windows Snipping shortcut (Win + Shift + S)
        if ((e.metaKey || e.osKey) && e.shiftKey && (e.key === 'S' || e.key === 's')) {
            overwriteClipboard();
            e.preventDefault();
            return false;
        }

        // Suppress native browser print routing tasks (Ctrl+P / Cmd+P)
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            alert("File execution security policy: Printing blocks are active.");
            e.preventDefault();
            return false;
        }

        // Suppress standard system local save structures (Ctrl+S / Cmd+S)
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            alert("Local dynamic cache file storage is restricted.");
            e.preventDefault();
            return false;
        }

        // Neutralize Developer Inspect shortcuts (F12 / Ctrl+Shift+I / Cmd+Opt+I / Ctrl+U)
        if (
            e.key === 'F12' || 
            ((e.ctrlKey || e.metaKey) && e.shiftKey && (e.key === 'I' || e.key === 'i' || e.key === 'J' || e.key === 'j' || e.key === 'C' || e.key === 'c')) ||
            ((e.ctrlKey || e.metaKey) && (e.key === 'U' || e.key === 'u'))
        ) {
            e.preventDefault();
            return false;
        }
    });

    // 3. Clear clipboard states if standard copy methods fire past text selection blocks
    document.addEventListener('copy', function(e) {
        e.preventDefault();
        alert("Clipboard structural extraction tasks are disabled.");
        return false;
    });

    // 4. ANTI-SNIPPING TOOL TOOLKIT: Dynamic blurring if window focus is broken
    // When snippet capture focus drops standard frames out of active visibility loops, it triggers a visual gray blur.
    window.addEventListener('blur', function() {
        secureContainer.classList.add('blurred-content');
        overwriteClipboard();
    });

    window.addEventListener('focus', function() {
        secureContainer.classList.remove('blurred-content');
    });
});
</script>

<?php include("../includes/footer.php"); ?>