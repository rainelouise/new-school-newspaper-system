<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/classes/Auth.php';

$auth = new Auth();
$auth->requireRole('admin');

$categoryModel = new Category();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['name'])) {
        $categoryModel->create($_POST['name']);
    } elseif (!empty($_POST['delete_id'])) {
        $categoryModel->delete($_POST['delete_id']);
    }
    header("Location: categories.php");
    exit;
}

$categories = $categoryModel->getAll();
?>

<?php include __DIR__ . '/templates/layout.php'; ?>

<div class="container">
    <h1>Manage Categories</h1>
    <form method="POST">
        <input type="text" name="name" placeholder="New Category" required>
        <button type="submit">Add</button>
    </form>

    <ul>
        <?php foreach ($categories as $cat): ?>
            <li>
                <?= htmlspecialchars($cat['name']) ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="delete_id" value="<?= $cat['id'] ?>">
                    <button type="submit" onclick="return confirm('Delete this category?')">Delete</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</div>