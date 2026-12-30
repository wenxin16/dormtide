<?php
require '../includes/auth.php';
requireStudent();
require '../config/db.php';
include '../includes/header.php';

$stmt = $pdo->prepare("SELECT c.*, cat.category_name FROM complaints c JOIN categories cat ON c.category_id = cat.category_id WHERE c.user_id = ? ORDER BY c.submitted_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$complaints = $stmt->fetchAll();
?>
<h2 data-i18n="track_title">Track My Complaints</h2>
<table class="table">
    <tr>
        <th data-i18n="tracking_no">Tracking No</th>
        <th data-i18n="title">Title</th>
        <th data-i18n="category">Category</th>
        <th data-i18n="status">Status</th>
        <th data-i18n="urgency">Urgency</th>
        <th data-i18n="submitted">Submitted</th>
    </tr>
    <?php foreach ($complaints as $c): ?>
        <tr>
            <td><?php echo htmlspecialchars($c['tracking_number']); ?></td>
            <td><?php echo htmlspecialchars($c['title']); ?></td>
            <td><?php echo htmlspecialchars($c['category_name']); ?></td>
            <td><span class="badge <?php echo strtolower(str_replace(' ', '-', $c['status'])); ?>"><?php echo $c['status']; ?></span></td>
            <td><?php echo $c['urgency']; ?></td>
            <td><?php echo $c['submitted_at']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>