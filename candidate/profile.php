<?php
session_start();
include("../includes/db.php");
include("../includes/header.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Safe fetch of user profile definitions
$profile_query = mysqli_query($conn, "SELECT * FROM user_profiles WHERE user_id='$user_id'");
$profile = mysqli_fetch_assoc($profile_query);

// If no profile exists yet in the database, initialize empty fallback strings
if (!$profile) {
    $profile = [
        'education' => '',
        'contact' => '',
        'description' => '',
        'photo' => ''
    ];
}
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Global hard lock preventing layout drift */
}

.main-container {
    display: flex;
    min-height: calc(100vh - 60px);
    flex-direction: row;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

.content { 
    flex: 1;
    padding: 20px; 
    background-color: #f8fafc; /* Clean subtle neutral background tint */
    min-width: 0; /* Prevents container from stretching flex-parent dimensions */
    max-width: 100%;
    box-sizing: border-box;
}

.profile-card {
    width: 100%;
    max-width: 1000px; /* Switched from rigid 1000px width to flexible max-width layout */
    margin: 30px auto;
    background: white;
    border-radius: 14px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.08);
    padding: 30px;
    box-sizing: border-box;
}

.profile-top {
    display: flex;
    gap: 30px;
    align-items: center;
}

.profile-img {
    position: relative;
    width: 130px;
    height: 130px;
    cursor: pointer;
    flex-shrink: 0;
}

.profile-img img {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #1e293b;
}

.overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0,0,0,0.6);
    color: white;
    font-size: 12px;
    text-align: center;
    padding: 6px;
    border-radius: 0 0 50% 50%;
    opacity: 0;
    transition: 0.3s;
}

.profile-img:hover .overlay { opacity: 1; }

.profile-info {
    flex: 1;
    min-width: 0; /* Prevents internal text scaling overflow errors */
}

.profile-info h2 {
    margin: 0 0 5px 0;
    font-size: 26px;
    color: #1e293b;
}

.info-row {
    margin-top: 12px;
    font-size: 16px;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap; /* Wraps row items safely into multiple lines on mobile screens */
}

.edit {
    cursor: pointer;
    color: #2563eb;
    font-size: 14px;
    user-select: none;
    display: inline-flex;
    align-items: center;
}

.edit-input {
    display: none;
    padding: 6px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 15px;
    outline: none;
    max-width: 100%;
    box-sizing: border-box;
}
.edit-input:focus {
    border-color: #2563eb;
}

.save-hint {
    font-size: 12px;
    color: #94a3b8;
    display: none;
    margin-top: 6px;
}

/* ── LAYOUT SCREEN BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Shifts layout structure cleanly into single vertical stacks */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 15px 10px;
    }
    .profile-card {
        padding: 20px;
        margin: 15px auto;
    }
    .profile-top {
        flex-direction: column; /* Center stack profile layout mechanics on mobile monitors */
        text-align: center;
        gap: 15px;
    }
    .info-row {
        justify-content: center; /* Harmonizes centered item adjustments for smaller phones */
        font-size: 15px;
    }
    .edit-input {
        width: 100%; /* Expands field dimensions logically on dense small screens */
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="profile-card">

            <div class="profile-top">

                <div class="profile-img" onclick="document.getElementById('photoInput').click();">
                    <?php if(!empty($profile['photo'])): ?>
                        <img id="profilePhoto" src="../uploads/<?php echo htmlspecialchars($profile['photo']); ?>">
                    <?php else: ?>
                        <img id="profilePhoto" src="../assets/default.png">
                    <?php endif; ?>
                    <div class="overlay">Change Photo</div>
                </div>

                <form method="POST" enctype="multipart/form-data" action="update_photo.php" id="photoForm">
                    <input type="file" name="photo" id="photoInput" accept="image/*" onchange="this.form.submit()" style="display:none;">
                </form>

                <div class="profile-info">

                    <h2><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User Profile'); ?></h2>

                    <div class="info-row">
                        <i class="fa fa-graduation-cap" aria-hidden="true" style="color: #475569; width: 20px;"></i> Qualification:
                        <span id="eduText"><?php echo htmlspecialchars($profile['education'] ?: 'Not added'); ?></span>
                        <span class="edit" onclick="editField('edu')" title="Edit Qualification">
                            <i class="fa fa-pencil" aria-hidden="true" style="margin-left: 5px;"></i>
                        </span>
                        <input class="edit-input" id="eduInput" value="<?php echo htmlspecialchars($profile['education'] ?? ''); ?>">
                    </div>

                    <div class="info-row">
                        <i class="fa fa-phone" aria-hidden="true" style="color: #475569; width: 20px;"></i> Contact:
                        <span id="contactText"><?php echo htmlspecialchars($profile['contact'] ?: 'Not added'); ?></span>
                        <span class="edit" onclick="editField('contact')" title="Edit Contact">
                            <i class="fa fa-pencil" aria-hidden="true" style="margin-left: 5px;"></i>
                        </span>
                        <input class="edit-input" id="contactInput" value="<?php echo htmlspecialchars($profile['contact'] ?? ''); ?>">
                    </div>

                </div>
            </div>

            <div class="info-row" style="margin-top:20px;">
                <i class="fa fa-file-text-o" aria-hidden="true" style="color: #475569; width: 20px;"></i> Bio:
                <span id="bioText"><?php echo htmlspecialchars($profile['description'] ?: 'Not added'); ?></span>
                <span class="edit" onclick="editField('bio')" title="Edit Bio">
                    <i class="fa fa-pencil" aria-hidden="true" style="margin-left: 5px;"></i>
                </span>
            </div>

            <textarea class="edit-input" id="bioInput" style="width:100%; min-height:80px; margin-top:10px; resize:vertical;"><?php echo htmlspecialchars($profile['description'] ?? ''); ?></textarea>
            <div class="save-hint" id="bioHint">Press Ctrl+Enter to save updates, or click outside to log modifications.</div>

        </div> 
    </div> 
</div> 

<?php include("../includes/footer.php"); ?>

<script>
// Prevent simultaneous duplicate submissions between blur and enter mechanics
let isSaving = false;

/* ── SHOW INPUT, HIDE TEXT ── */
function editField(type) {
    if (type === 'edu') {
        toggle('eduText', 'eduInput', 'inline-block');
    } else if (type === 'contact') {
        toggle('contactText', 'contactInput', 'inline-block');
    } else if (type === 'bio') {
        toggle('bioText', 'bioInput', 'block');
        document.getElementById('bioHint').style.display = 'block';
    }
}

function toggle(textId, inputId, displayType) {
    document.getElementById(textId).style.display = 'none';
    const input = document.getElementById(inputId);
    input.style.display = displayType;
    
    // Set focus and move cursor to end of text
    input.focus();
    const val = input.value;
    input.value = '';
    input.value = val;
}

/* ── AJAX SAVE ── */
function saveData(type, inputId, textId) {
    const input = document.getElementById(inputId);

    // Skip tracking if field is already hidden or engine is processing
    if (input.style.display === 'none' || isSaving) return;

    const value = input.value.trim();

    if (value === '') {
        alert('This profile field cannot be left blank.');
        setTimeout(() => { input.focus(); }, 10);
        return;
    }

    isSaving = true;

    fetch("../candidate/update_profiles.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "type=" + encodeURIComponent(type) + "&value=" + encodeURIComponent(value)
    })
    .then(res => res.text())
    .then(res => {
        if (res.trim() === "success") {
            const textEl = document.getElementById(textId);
            textEl.innerText = value;
            textEl.style.display = 'inline';
            input.style.display = 'none';

            if (inputId === 'bioInput') {
                document.getElementById('bioHint').style.display = 'none';
            }
        } else {
            alert("Storage transmission error. Please attempt again.");
            input.focus();
        }
    })
    .catch(() => {
        alert("Network communication timeout error.");
        input.focus();
    })
    .finally(() => {
        isSaving = false;
    });
}

/* ── EDUCATION INTERACTION HANDLERS ── */
document.getElementById("eduInput").addEventListener("keydown", function(e) {
    if (e.key === "Enter") { 
        e.preventDefault(); 
        saveData("education", "eduInput", "eduText"); 
    }
});
document.getElementById("eduInput").addEventListener("blur", function() {
    saveData("education", "eduInput", "eduText");
});

/* ── CONTACT INTERACTION HANDLERS ── */
document.getElementById("contactInput").addEventListener("keydown", function(e) {
    if (e.key === "Enter") { 
        e.preventDefault(); 
        saveData("contact", "contactInput", "contactText"); 
    }
});
document.getElementById("contactInput").addEventListener("blur", function() {
    saveData("contact", "contactInput", "contactText");
});

/* ── BIO TEXTAREA INTERACTION HANDLERS ── */
document.getElementById("bioInput").addEventListener("keydown", function(e) {
    if (e.key === "Enter" && e.ctrlKey) {   
        e.preventDefault();
        saveData("bio", "bioInput", "bioText");
    }
});
document.getElementById("bioInput").addEventListener("blur", function() {
    saveData("bio", "bioInput", "bioText");
});
</script>