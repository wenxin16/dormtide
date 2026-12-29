<?php
require '../includes/auth.php';
requireAdmin();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complaint_id = (int)$_POST['complaint_id'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("SELECT status FROM complaints WHERE complaint_id = ?");
    $stmt->execute([$complaint_id]);
    $old = $stmt->fetch()['status'];

    if ($status === 'Resolved') {
        $stmt = $pdo->prepare("UPDATE complaints SET status = ?, resolved_at = NOW() WHERE complaint_id = ?");
    } else {
        $stmt = $pdo->prepare("UPDATE complaints SET status = ? WHERE complaint_id = ?");
    }
    $stmt->execute([$status, $complaint_id]);

    $stmt = $pdo->prepare("INSERT INTO status_logs (complaint_id, admin_id, old_status, new_status, remarks) VALUES (?, ?, ?, ?, 'Status updated by admin')");
    $stmt->execute([$complaint_id, $_SESSION['admin_id'], $old, $status]);
}
header('Location: dashboard.php');
exit;