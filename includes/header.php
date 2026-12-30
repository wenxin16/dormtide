<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Detect base URL dynamically so it works whether folder is /dormtide or root
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if (strpos($_SERVER['SCRIPT_NAME'], '/student/') !== false || strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) {
    $base = dirname($base);
}
$base = ($base === '/' || $base === '\\' || $base === '.') ? '' : $base;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DormTide | Hostel Maintenance Management</title>
    <link rel="stylesheet" href="<?php echo $base; ?>/assets/css/style.css">

    <!-- Apply saved theme & language before page renders (prevents flash) -->
    <script>
        (function () {
            if (localStorage.getItem('dormtide-theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body>
<header class="topbar">
    <div class="brand">
        <a href="<?php echo $base; ?>/index.php" style="color:#fff; text-decoration:none;">DormTide</a>
    </div>

    <nav class="nav-links">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?php echo $base; ?>/student/dashboard.php" data-i18n="dashboard">Dashboard</a>
            <a href="<?php echo $base; ?>/student/submit_complaint.php" data-i18n="submit">Submit Complaint</a>
            <a href="<?php echo $base; ?>/student/track.php" data-i18n="track">Track</a>
            <a href="<?php echo $base; ?>/student/history.php" data-i18n="history">History</a>
            <a href="<?php echo $base; ?>/student/delete_account.php" data-i18n="delete_account">Delete Account</a>
            <a href="<?php echo $base; ?>/logout.php" data-i18n="logout">Logout</a>

        <?php elseif (isset($_SESSION['admin_id'])): ?>
            <a href="<?php echo $base; ?>/admin/dashboard.php" data-i18n="admin_dashboard">Admin Dashboard</a>
            <a href="<?php echo $base; ?>/admin/feedback_list.php" data-i18n="feedback">Feedback</a>
            <a href="<?php echo $base; ?>/logout.php" data-i18n="logout">Logout</a>

        <?php else: ?>
            <a href="<?php echo $base; ?>/index.php" data-i18n="home">Home</a>
            <a href="<?php echo $base; ?>/login.php" data-i18n="login">Login</a>
            <a href="<?php echo $base; ?>/register.php" data-i18n="register">Register</a>
        <?php endif; ?>
    </nav>

    <div class="header-controls">
        <!-- Dark Mode Toggle -->
        <button type="button" class="btn small secondary" onclick="toggleTheme()" title="Toggle Dark Mode">
            🌙 <span data-i18n="theme">Theme</span>
        </button>

        <!-- Language Selector -->
        <select class="lang-select" onchange="changeLanguage(this.value)" aria-label="Language">
            <option value="en">English</option>
            <option value="ms">Bahasa Melayu</option>
            <option value="zh">中文</option>
        </select>
    </div>
</header>
<main class="container">