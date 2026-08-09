<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include(__DIR__ . "/db.php");

/* =========================
    USER PHOTO LOGIC
========================= */
$userPhoto = "/exam_system/assets/default.png";

if(isset($_SESSION['user_id'])){

    $uid = $_SESSION['user_id'];

    $q = mysqli_query($conn, "SELECT photo FROM user_profiles WHERE user_id='$uid'");
    $row = mysqli_fetch_assoc($q);

    if($row && !empty($row['photo'])){

        $filePath = __DIR__ . "/../uploads/" . $row['photo'];

        if(file_exists($filePath)){
            $userPhoto = "/exam_system/uploads/" . $row['photo'];
        }
    }
}

/* Check the logo file actually exists on disk before trying to render it.
   If it's missing/misspelled, fall back to text initials instead of a broken image icon. */
$logoFsPath = __DIR__ . "/../assets/images/logo.png";
$logoExists = file_exists($logoFsPath);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GeoLearningHub - Loksewa Preparation Platform</title>

    <link rel="stylesheet" href="/exam_system/assets/css/style.css">
    <link rel="stylesheet" href="/exam_system/assets/css/header.css">
    <link rel="stylesheet" href="/exam_system/assets/css/sidebar.css">
    <link rel="stylesheet" href="/exam_system/assets/css/footer.css">
    <link rel="stylesheet" href="/exam_system/assets/css/dashboard.css">
    <link rel="stylesheet" href="/exam_system/assets/css/notice.css">
    <link rel="stylesheet" href="/exam_system/assets/css/exam.css">
    <link rel="stylesheet" href="/exam_system/assets/css/question.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* ── SHARED LAYOUT VARIABLES (also declared in sidebar.php so both
           files agree even if included independently / in any order) ── */
        :root{
            --header-height: 68px;
            --header-height-tablet: 60px;
            --header-height-mobile: 54px;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;
        }

        html, body{
            margin: 0;
            padding: 0;
        }

        /* ── STRUCTURAL RESPONSIVE BASE FOR HEADER ── */
        .main-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            box-sizing: border-box;
            width: 100%;
            flex-wrap: nowrap; /* fixed height needs a single row; we hide/shrink content instead of wrapping */
            gap: 12px;
            z-index: 1200; /* stays above the sidebar (1050) and its overlay (1040) */
            background: #0f172a; /* fallback in case header.css hasn't loaded yet */
        }

        .logo a {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            min-width: 0; /* allows text truncation instead of pushing layout */
        }

        .logo-img,
        .logo-fallback {
            height: 48px;
            width: 48px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            flex-shrink: 0;
        }

        /* Text-based fallback shown when the logo image file is missing */
        .logo-fallback {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1e293b;
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            border: 2px solid rgba(255,255,255,0.15);
        }

        .brand-text-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
        }
        .brand-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.1;
            letter-spacing: 0.3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .brand-subtitle {
            font-size: 0.75rem;
            font-weight: 500;
            color: #a3a3a3;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-img {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.15);
            background: #1e293b; /* shows as a neutral circle while loading */
        }

        .welcome-text{
            color: #e2e8f0;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .login-btn{
            cursor: pointer;
        }

        /* Push all page content below the fixed header.
           Give your main wrapper class="page-body" (or add this rule to
           whatever wrapper holds your sidebar + main content). */
        .page-body{
            padding-top: var(--header-height);
        }

        /* ── MEDIA QUERIES FOR TABLET & MOBILE DEVICES ── */
        @media screen and (max-width: 768px) {
            .main-header {
                height: var(--header-height-tablet);
                padding: 0 16px;
            }
            .page-body{
                padding-top: var(--header-height-tablet);
            }
            .brand-title {
                font-size: 1.15rem;
            }
            .brand-subtitle {
                font-size: 0.7rem;
            }
            .welcome-text {
                display: none;
            }
            .logo-img,
            .logo-fallback {
                height: 42px;
                width: 42px;
            }
        }

        @media screen and (max-width: 480px) {
            .main-header {
                height: var(--header-height-mobile);
                padding: 0 12px;
            }
            .page-body{
                padding-top: var(--header-height-mobile);
            }
            .logo-img,
            .logo-fallback {
                height: 34px;
                width: 34px;
                font-size: 0.8rem;
            }
            .brand-title {
                font-size: 1rem;
            }
            .brand-subtitle {
                display: none;
            }
            .header-right {
                gap: 8px;
            }
            .header-user {
                gap: 8px;
            }
            .user-img{
                width: 32px;
                height: 32px;
            }
        }
    </style>
</head>

<body>

<header class="main-header">

    <div class="logo">
        <a href="/exam_system/candidate/dashboard.php">

            <?php if($logoExists): ?>
                <img src="/exam_system/assets/images/logo.png"
                     alt="GeoLearningHub"
                     class="logo-img"
                     onerror="this.replaceWith(Object.assign(document.createElement('div'),{className:'logo-fallback',textContent:'GH'}))">
            <?php else: ?>
                <div class="logo-fallback">GH</div>
            <?php endif; ?>

            <div class="brand-text-container">
                <span class="brand-title">GeoLearningHub</span>
                <span class="brand-subtitle">Survey Officer, Surveyor &amp; Amin</span>
            </div>
        </a>
    </div>

    <div class="header-right">

        <?php if(isset($_SESSION['user_name'])): ?>

            <div class="header-user">

                <div class="user-box">

                    <img src="<?php echo $userPhoto; ?>"
                         class="user-img"
                         alt="User"
                         onerror="this.onerror=null;this.src='/exam_system/assets/default.png';">

                    <span class="welcome-text">
                        Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>

                </div>

                <a href="/exam_system/auth/logout.php">
                    <button class="login-btn logout-btn">
                        Logout
                    </button>
                </a>

            </div>

        <?php else: ?>

            <a href="/exam_system/auth/login.php">
                <button class="login-btn">Login</button>
            </a>

        <?php endif; ?>

    </div>

</header>