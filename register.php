<?php
require 'config/db.php';
include 'includes/header.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['student_name']);
    $email = trim($_POST['student_email']);
    $password = $_POST['password'];
    $room = trim($_POST['room_number']);
    $phone = trim($_POST['phone_number']);

    if ($name === '' || $email === '' || $password === '' || $room === '') {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE student_email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (student_name, student_email, password_hash, room_number, phone_number) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hash, $room, $phone]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<h2>Student Registration</h2>
<?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<form method="POST" class="card">
    <label>Name <input type="text" name="student_name" required></label>
    <label>Email <input type="email" name="student_email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <label>Room Number <input type="text" name="room_number" required></label>
    <label>Phone <input type="text" name="phone_number"></label>
    <button type="submit" class="btn">Register</button>
</form>
<?php include 'includes/footer.php'; ?>