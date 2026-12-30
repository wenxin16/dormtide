<?php
require '../includes/auth.php';
requireStudent();
require '../config/db.php';
include '../includes/header.php';

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $category_id = (int)$_POST['category_id'];
    $photo_path = null;

    if (!empty($_FILES['photo']['name'])) {
        $uploadDir = __DIR__ . '/../assets/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = time() . '_' . basename($_FILES['photo']['name']);
        $target = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $photo_path = 'assets/uploads/' . $filename;
        }
    }

    if ($title === '' || $description === '' || $location === '') {
        $error = 'Please fill in required fields.';
    } else {
        $tracking = 'DT-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $stmt = $pdo->prepare("INSERT INTO complaints (tracking_number, user_id, category_id, title, description, location, photo_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$tracking, $_SESSION['user_id'], $category_id, $title, $description, $location, $photo_path]);

        echo '<p class="success">Complaint submitted. Tracking Number: <strong>' . $tracking . '</strong></p>';
    }
}
?>
<h2 data-i18n="submit_title">Submit Maintenance Complaint</h2>
<?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
<form method="POST" enctype="multipart/form-data" class="card">
    <label><span data-i18n="title">Title</span>
        <input type="text" name="title" required>
    </label>
    <label><span data-i18n="category">Category</span>
        <select name="category_id" required>
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label><span data-i18n="location">Location (Block / Room)</span>
        <input type="text" name="location" required>
    </label>
    <label><span data-i18n="description">Description</span>
        <textarea name="description" rows="4" required></textarea>
    </label>
    <label><span data-i18n="photo">Photo Evidence</span>
        <input type="file" name="photo" accept="image/*">
    </label>
    <button type="submit" class="btn" data-i18n="btn_submit">Submit Complaint</button>
</form>
<?php include '../includes/footer.php'; ?>