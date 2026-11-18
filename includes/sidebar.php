<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$user_role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : 'student';
?>

<style>
/* Same variable names as header.php — if this value ever needs to change,
   change it in both places (or better: move this whole :root block into
   style.css so there's truly one source of truth). */
:root{
    --header-height: 68px;
    --header-height-tablet: 60px;
    --header-height-mobile: 54px;
    --sidebar-width: 260px;
    --sidebar-collapsed-width: 70px;
}

/* ── TOGGLE BUTTON (arrow, only visible when collapsed) ── */
.sidebar-toggle-btn{
    display: none;
    position: fixed;
    top: calc(var(--header-height) + 10px);
    left: 10px;
    width: 38px;
    height: 38px;
    background: #0f172a;
    color: #f1f5f9;
    border: none;
    border-radius: 6px;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    z-index: 1100;
    transition: left 0.3s ease, transform 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
}

.sidebar-toggle-btn i{
    transition: transform 0.3s ease;
}

.sidebar-toggle-btn.is-expanded i{
    transform: rotate(180deg);
}

/* ── RESPONSIVE SIDEBAR BASE ── */
.sidebar {
    width: var(--sidebar-width);
    height: calc(100vh - var(--header-height));
    background: #0f172a;
    position: fixed;
    top: var(--header-height); /* always sits below the header now, desktop included */
    left: 0;
    overflow-y: auto;
    overflow-x: hidden;
    transition: width 0.3s ease, transform 0.3s ease;
    box-sizing: border-box;
    z-index: 1050;

    -ms-overflow-style: none;
    scrollbar-width: none;
}

.sidebar::-webkit-scrollbar { width: 6px; }
.sidebar::-webkit-scrollbar-track { background: transparent; }
.sidebar::-webkit-scrollbar-thumb {
    background: transparent;
    border-radius: 4px;
    transition: background 0.3s ease;
}
.sidebar:hover::-webkit-scrollbar-thumb {
    background: rgba(148, 163, 184, 0.3);
}

.sidebar h2 {
    padding: 20px;
    margin: 0;
    font-size: 1.25rem;
    color: #f1f5f9;
    white-space: nowrap;
    overflow: hidden;
}

.sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 20px;
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.2s;
    color: #cbd5e1;
    overflow: hidden;
}

.sidebar ul li a i {
    flex-shrink: 0;
    width: 20px;
    text-align: center;
    font-size: 16px;
}

.sidebar ul li a .link-text {
    transition: opacity 0.2s ease;
    opacity: 1;
}

.sidebar ul li a:hover {
    background: rgba(148, 163, 184, 0.1);
}

/* ── COLLAPSED / ICON-ONLY MODE (small screens) ── */
@media screen and (max-width: 992px) {

    .sidebar-toggle-btn{
        display: flex;
        top: calc(var(--header-height-tablet) + 10px);
    }

    .sidebar {
        width: var(--sidebar-collapsed-width);
        top: var(--header-height-tablet);
        height: calc(100vh - var(--header-height-tablet));
    }

    .sidebar h2 .full-title {
        display: none;
    }

    .sidebar ul li a .link-text {
        opacity: 0;
        width: 0;
        display: none;
    }

    .sidebar ul li a {
        justify-content: center;
        padding: 16px 0;
    }

    .sidebar.expanded {
        width: var(--sidebar-width);
        box-shadow: 4px 0 15px rgba(0,0,0,0.35);
    }

    .sidebar.expanded h2 .full-title {
        display: inline;
    }

    .sidebar.expanded ul li a {
        justify-content: flex-start;
        padding: 14px 20px;
    }

    .sidebar.expanded ul li a .link-text {
        opacity: 1;
        width: auto;
        display: inline;
    }

    .sidebar.expanded ~ .sidebar-toggle-btn {
        left: calc(var(--sidebar-width) - 48px);
    }
}

@media screen and (max-width: 480px) {
    .sidebar-toggle-btn{
        top: calc(var(--header-height-mobile) + 10px);
    }
    .sidebar {
        top: var(--header-height-mobile);
        height: calc(100vh - var(--header-height-mobile));
    }
    .sidebar.expanded {
        width: 85vw;
        max-width: 280px;
    }
    .sidebar.expanded ~ .sidebar-toggle-btn {
        left: calc(85vw - 48px);
    }
}

.sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    top: var(--header-height);
    background: rgba(0,0,0,0.4);
    z-index: 1040;
}
.sidebar-overlay.active {
    display: block;
}
</style>

<button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" aria-label="Toggle sidebar">
    <i class="fa fa-angle-right"></i>
</button>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar" id="mainSidebar">

    <h2><span class="full-title">Menu</span></h2>

    <ul>
        <li>
            <a href="/exam_system/candidate/dashboard.php">
                <i class="fa fa-home"></i> <span class="link-text">Dashboard</span>
            </a>
        </li>

        <li>
            <a href="/exam_system/candidate/syllabus_materials.php">
                <i class="fa fa-book"></i> <span class="link-text">Materials</span>
            </a>
        </li>

        <li>
            <a href="/exam_system/candidate/exams.php">
                <i class="fa fa-file"></i> <span class="link-text">Exams</span>
            </a>
        </li>

        <li>
            <a href="/exam_system/candidate/results.php">
                <i class="fa fa-chart-line"></i> <span class="link-text">Results</span>
            </a>
        </li>

        <?php if($user_role === 'admin' || $user_role === 'manager'): ?>

            <li>
                <a href="/exam_system/candidate/add_notices.php">
                    <i class="fa fa-bell"></i> <span class="link-text">Add Notices</span>
                </a>
            </li>
            <li>
                <a href="/exam_system/candidate/add_question.php">
                     <i class="fa fa-plus"></i> <span class="link-text">Add Question</span>
                </a>
            </li>
            <li>
                <a href="/exam_system/candidate/add_notes.php">
                     <i class="fa fa-book"></i> <span class="link-text">Add Notes</span>
                </a>
            </li>
            <li>
                <a href="/exam_system/admin/verify_payment.php">
                     <i class="fa fa-check"></i> <span class="link-text">Verify Payment</span>
                </a>
            </li>
            <li>
                <a href="/exam_system/admin/view_answer.php">
                     <i class="fa fa-book"></i> <span class="link-text">View Answer</span>
                </a>
            </li>
            <li>
                <a href="/exam_system/admin/select_questions.php">
                     <i class="fa fa-question-circle"></i> <span class="link-text">Select Questions</span>
                </a>
            </li>
            <li>
                <a href="/exam_system/admin/questions_bank.php">
                     <i class="fa fa-bank"></i> <span class="link-text">Questions Bank</span>
                </a>
            </li>

            <?php if($user_role === 'admin'): ?>
                <li>
                   <a href="../admin/assign_role.php" class="sidebar-link">
                        <i class="fa fa-users-cog"></i> <span class="link-text">Assign User Roles</span>
                    </a>
                </li>
            <?php endif; ?>

        <?php endif; ?>

        <li>
            <a href="/exam_system/candidate/profile.php">
                <i class="fa fa-user"></i> <span class="link-text">Profile</span>
            </a>
        </li>
        <li>
            <a href="/exam_system/candidate/contact.php">
                <i class="fa fa-address-book"></i> <span class="link-text">Contact</span>
            </a>
        </li>
        <li class="sidebar-item">
    <a href="/exam_system/admin/view_queries.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'view_queries.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-headset" style="width: 20px;"></i>
        <span>Student Queries</span>
    </a>
</li>
    </ul>

</div>

<script>
(function(){
    var sidebar   = document.getElementById('mainSidebar');
    var toggleBtn = document.getElementById('sidebarToggleBtn');
    var overlay   = document.getElementById('sidebarOverlay');

    function isMobile(){
        return window.matchMedia('(max-width: 992px)').matches;
    }

    function expandSidebar(){
        sidebar.classList.add('expanded');
        toggleBtn.classList.add('is-expanded');
        if(isMobile()){
            overlay.classList.add('active');
        }
    }

    function collapseSidebar(){
        sidebar.classList.remove('expanded');
        toggleBtn.classList.remove('is-expanded');
        overlay.classList.remove('active');
    }

    toggleBtn.addEventListener('click', function(e){
        e.stopPropagation();
        if(sidebar.classList.contains('expanded')){
            collapseSidebar();
        } else {
            expandSidebar();
        }
    });

    overlay.addEventListener('click', collapseSidebar);

    window.addEventListener('resize', function(){
        if(!isMobile()){
            collapseSidebar();
        }
    });
})();
</script>