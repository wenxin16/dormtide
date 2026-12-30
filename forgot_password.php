<?php
require 'config/db.php';
include 'includes/header.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE student_email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE user_id = ?")
            ->execute([$token, $expires, $user['user_id']]);

        $link = "http://localhost/dormtide/reset_password.php?token=$token";
        $message = "Reset link: <a href='$link'>$link</a>";
    } else {
        $message = "If that email exists, a reset link has been generated.";
    }
}
?>
<h2 data-i18n="forgot_password">Forgot Password</h2>
<?php if ($message): ?><p class="success"><?php echo $message; ?></p><?php endif; ?>
<form method="POST" class="card">
    <label><span data-i18n="email">Email</span>
        <input type="email" name="email" required>
    </label>
    <button type="submit" class="btn" data-i18n="btn_submit">Send Reset Link</button>
</form>
<?php include 'includes/footer.php'; ?>