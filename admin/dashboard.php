<?php
require '../includes/auth.php';
requireAdmin();
require '../config/db.php';
include '../includes/header.php';

$complaints = $pdo->query("SELECT c.*, u.student_name, cat.category_name FROM complaints c JOIN users u ON c.user_id = u.user_id JOIN categories cat ON c.category_id = cat.category_id ORDER BY c.urgency DESC, c.submitted_at DESC")->fetchAll();
$technicians = $pdo->query("SELECT * FROM admins WHERE role = 'Technician'")->fetchAll();
?>
<h2>Admin Dashboard</h2>
<table class="table">
    <tr><th>Tracking</th><th>Student</th><th>Title</th><th>Category</th><th>Status</th><th>Urgency</th><th>Assign Technician</th><th>Update Status</th></tr>
    <?php foreach ($complaints as $c): ?>
    <tr>
        <td><?php echo htmlspecialchars($c['tracking_number']); ?></td>
        <td><?php echo htmlspecialchars($c['student_name']); ?></td>
        <td><?php echo htmlspecialchars($c['title']); ?></td>
        <td><?php echo htmlspecialchars($c['category_name']); ?></td>
        <td><?php echo $c['status']; ?></td>
        <td><?php echo $c['urgency']; ?></td>
        <td>
            <form method="POST" action="assign.php" class="inline">
                <input type="hidden" name="complaint_id" value="<?php echo $c['complaint_id']; ?>">
                <select name="technician_id" required>
                    <?php foreach ($technicians as $t): ?>
                        <option value="<?php echo $t['admin_id']; ?>"><?php echo htmlspecialchars($t['admin_name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn small">Assign</button>
            </form>
        </td>
        <td>
            <form method="POST" action="update_status.php" class="inline">
                <input type="hidden" name="complaint_id" value="<?php echo $c['complaint_id']; ?>">
                <select name="status">
                    <option <?php echo $c['status']==='Pending'?'selected':''; ?>>Pending</option>
                    <option <?php echo $c['status']==='In Progress'?'selected':''; ?>>In Progress</option>
                    <option <?php echo $c['status']==='Resolved'?'selected':''; ?>>Resolved</option>
                </select>
                <button class="btn small">Update</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>