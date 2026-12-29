<?php
require '../includes/auth.php';
requireAdmin();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complaint_id = (int)$_POST['complaint_id'];
    $technician_id = (int)$_POST['technician_id'];
    $stmt = $pdo->prepare("INSERT INTO assignments (complaint_id, admin_id, technician_id) VALUES (?, ?, ?)");
    $stmt->execute([$complaint_id, $_SESSION['admin_id'], $technician_id]);

    $stmt = $pdo->prepare("UPDATE complaints SET status = 'In Progress' WHERE complaint_id = ?");
    $stmt->execute([$complaint_id]);

    $stmt = $pdo->prepare("INSERT INTO status_logs (complaint_id, admin_id, old_status, new_status, remarks) VALUES (?, ?, 'Pending', 'In Progress', 'Technician assigned')");
    $stmt->execute([$complaint_id, $_SESSION['admin_id']]);
}
header('Location: dashboard.php');
exit;