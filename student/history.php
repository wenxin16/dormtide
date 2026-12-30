<?php
require '../includes/auth.php';
requireStudent();
require '../config/db.php';
include '../includes/header.php';

$stmt = $pdo->prepare("SELECT c.*, cat.category_name FROM complaints c JOIN categories cat ON c.category_id = cat.category_id WHERE c.user_id = ? ORDER BY c.submitted_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$complaints = $stmt->fetchAll();
?>
<h2 data-i18n="history_title">Maintenance History</h2>
<table class="table">
    <tr>
        <th data-i18n="tracking_no">Tracking No</th>
        <th data-i18n="title">Title</th>
        <th data-i18n="location">Location (Block / Room)</th>
        <th data-i18n="status">Status</th>
        <th data-i18n="resolved_at">Resolved At</th>
        <th data-i18n="action">Action</th>
    </tr>
    <?php foreach ($complaints as $c): ?>
        <tr>
            <td><?php echo htmlspecialchars($c['tracking_number']); ?></td>
            <td><?php echo htmlspecialchars($c['title']); ?></td>
            <td><?php echo htmlspecialchars($c['location']); ?></td>
            <td><?php echo $c['status']; ?></td>
            <td><?php echo $c['resolved_at'] ?? '-'; ?></td>
            <td>
                <?php if ($c['status'] === 'Resolved'): ?>
                    <a class="btn small" href="feedback.php?complaint_id=<?php echo $c['complaint_id']; ?>" data-i18n="give_feedback">Give Feedback</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>