<?php
require 'config/db.php';
include 'includes/header.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check student
    $stmt = $pdo->prepare("SELECT * FROM users WHERE student_email = ? AND account_status = 'Active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['student_name'] = $user['student_name'];
        header('Location: student/dashboard.php');
        exit;
    }

    // Check admin/technician
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE admin_email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['admin_name'];
        $_SESSION['admin_role'] = $admin['role'];
        header('Location: admin/dashboard.php');
        exit;
    }

    $error = 'Invalid email or password.';
}
?>
<h2>Login</h2>
<?php if (isset($_GET['registered'])): ?><p class="success">Registration successful. Please log in.</p><?php endif; ?>
<?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<form method="POST" class="card">
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button type="submit" class="btn">Login</button>
</form>
<?php include 'includes/footer.php'; ?>