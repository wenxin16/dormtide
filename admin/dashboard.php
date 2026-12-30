<?php
require '../includes/auth.php';
requireAdmin();
require '../config/db.php';
include '../includes/header.php';

$complaints = $pdo->query("SELECT c.*, u.student_name, cat.category_name FROM complaints c JOIN users u ON c.user_id = u.user_id JOIN categories cat ON c.category_id = cat.category_id ORDER BY c.urgency DESC, c.submitted_at DESC")->fetchAll();
$technicians = $pdo->query("SELECT * FROM admins WHERE role = 'Technician'")->fetchAll();
?>
<h2 data-i18n="admin_title">Admin Dashboard</h2>
<table class="table">
    <tr>
        <th data-i18n="tracking_no">Tracking No</th>
        <th data-i18n="student">Student</th>
        <th data-i18n="title">Title</th>
        <th data-i18n="category">Category</th>
        <th data-i18n="status">Status</th>
        <th data-i18n="urgency">Urgency</th>
        <th data-i18n="assign_technician">Assign Technician</th>
        <th data-i18n="update_status">Update Status</th>
    </tr>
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
                <button class="btn small" data-i18n="assign">Assign</button>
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
                <button class="btn small" data-i18n="update">Update</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include '../includes/footer.php'; ?>