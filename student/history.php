<?php
require '../includes/auth.php';
requireStudent();
require '../config/db.php';
include '../includes/header.php';

$stmt = $pdo->prepare("SELECT c.*, cat.category_name FROM complaints c JOIN categories cat ON c.category_id = cat.category_id WHERE c.user_id = ? ORDER BY c.submitted_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$complaints = $stmt->fetchAll();
?>
<h2>Maintenance History</h2>
<table class="table">
    <tr><th>Tracking No</th><th>Title</th><th>Location</th><th>Status</th><th>Resolved At</th><th>Action</th></tr>
    <?php foreach ($complaints as $c): ?>
        <tr>
            <td><?php echo htmlspecialchars($c['tracking_number']); ?></td>
            <td><?php echo htmlspecialchars($c['title']); ?></td>
            <td><?php echo htmlspecialchars($c['location']); ?></td>
            <td><?php echo $c['status']; ?></td>
            <td><?php echo $c['resolved_at'] ?? '-'; ?></td>
            <td>
                <?php if ($c['status'] === 'Resolved'): ?>
                    <a class="btn small" href="feedback.php?complaint_id=<?php echo $c['complaint_id']; ?>">Give Feedback</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>