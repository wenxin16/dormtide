<?php
require '../includes/auth.php';
requireStudent();
require '../config/db.php';
include '../includes/header.php';

$complaint_id = (int)($_GET['complaint_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM complaints WHERE complaint_id = ? AND user_id = ? AND status = 'Resolved'");
$stmt->execute([$complaint_id, $_SESSION['user_id']]);
$complaint = $stmt->fetch();

if (!$complaint) {
    echo '<p class="error">Feedback is only available for resolved complaints.</p>';
    include '../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)$_POST['rating'];
    $comments = trim($_POST['comments']);
    $stmt = $pdo->prepare("INSERT INTO feedback (complaint_id, rating, comments) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating), comments = VALUES(comments)");
    $stmt->execute([$complaint_id, $rating, $comments]);
    echo '<p class="success">Thank you for your feedback.</p>';
}
?>
<h2><span data-i18n="feedback_title">Feedback</span> - <?php echo htmlspecialchars($complaint['tracking_number']); ?></h2>
<form method="POST" class="card">
    <label><span data-i18n="rating">Rating (1-5)</span>
        <input type="number" name="rating" min="1" max="5" required>
    </label>
    <label><span data-i18n="comments">Comments</span>
        <textarea name="comments" rows="4"></textarea>
    </label>
    <button type="submit" class="btn" data-i18n="btn_feedback">Submit Feedback</button>
</form>
<?php include '../includes/footer.php'; ?>