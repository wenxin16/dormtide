<?php
require '../includes/auth.php';
requireStudent();
require '../config/db.php';
include '../includes/header.php';

$stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM complaints WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) AS pending FROM complaints WHERE user_id = ? AND status = 'Pending'");
$stmt->execute([$_SESSION['user_id']]);
$pending = $stmt->fetch()['pending'];

$stmt = $pdo->prepare("SELECT COUNT(*) AS resolved FROM complaints WHERE user_id = ? AND status = 'Resolved'");
$stmt->execute([$_SESSION['user_id']]);
$resolved = $stmt->fetch()['resolved'];
?>
<h2><span data-i18n="welcome">Welcome</span>, <?php echo htmlspecialchars($_SESSION['student_name']); ?></h2>
<div class="stats">
    <div class="stat-card"><span data-i18n="total_complaints">Total Complaints</span>: <?php echo $total; ?></div>
    <div class="stat-card"><span data-i18n="pending">Pending</span>: <?php echo $pending; ?></div>
    <div class="stat-card"><span data-i18n="resolved">Resolved</span>: <?php echo $resolved; ?></div>
</div>
<p style="margin-top:20px;">
    <a href="delete_account.php" class="btn small danger" data-i18n="delete_account">Delete Account</a>
</p>
<?php include '../includes/footer.php'; ?>