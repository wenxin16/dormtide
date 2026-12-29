<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DormTide | Hostel Maintenance Management</title>
    <link rel="stylesheet" href="/dormtide/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">DormTide</div>
    <nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/dormtide/student/dashboard.php">Dashboard</a>
            <a href="/dormtide/student/submit_complaint.php">Submit Complaint</a>
            <a href="/dormtide/student/track.php">Track</a>
            <a href="/dormtide/student/history.php">History</a>
            <a href="/dormtide/logout.php">Logout</a>
        <?php elseif (isset($_SESSION['admin_id'])): ?>
            <a href="/dormtide/admin/dashboard.php">Admin Dashboard</a>
            <a href="/dormtide/admin/feedback_list.php">Feedback</a>
            <a href="/dormtide/logout.php">Logout</a>
        <?php else: ?>
            <a href="/dormtide/index.php">Home</a>
            <a href="/dormtide/login.php">Login</a>
            <a href="/dormtide/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">