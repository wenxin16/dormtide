<?php
require '../includes/auth.php';
requireAdmin();
require '../config/db.php';
include '../includes/header.php';

$feedbacks = $pdo->query("SELECT f.*, c.tracking_number, c.title FROM feedback f JOIN complaints c ON f.complaint_id = c.complaint_id ORDER BY f.submitted_at DESC")->fetchAll();
?>
<h2 data-i18n="feedback">Student Feedback</h2>
<table class="table">
    <tr>
        <th data-i18n="tracking_no">Tracking No</th>
        <th data-i18n="title">Title</th>
        <th data-i18n="rating">Rating (1-5)</th>
        <th data-i18n="comments">Comments</th>
        <th data-i18n="submitted">Submitted</th>
    </tr>
    <?php foreach ($feedbacks as $f): ?>
    <tr>
        <td><?php echo htmlspecialchars($f['tracking_number']); ?></td>
        <td><?php echo htmlspecialchars($f['title']); ?></td>
        <td><?php echo $f['rating']; ?> / 5</td>
        <td><?php echo htmlspecialchars($f['comments']); ?></td>
        <td><?php echo $f['submitted_at']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>