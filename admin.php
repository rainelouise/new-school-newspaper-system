<?php
require_once 'classes/Auth.php';
require_once 'models/Article.php';
require_once 'models/User.php';
require_once 'models/Notification.php';

$auth = new Auth();
$auth->requireAdmin();

$articleModel = new Article();
$userModel = new User();
$notificationModel = new Notification();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_article') {
    $articleId = $_POST['article_id'] ?? null;

    if ($articleId) {
        $article = $articleModel->find($articleId);
        if ($article) {
            $notificationModel->notifyArticleDeleted($article['author_id'], $article['title']);

            if ($articleModel->delete($articleId)) {
                $_SESSION['success_message'] = 'Article deleted successfully and author has been notified.';
            } else {
                $_SESSION['error_message'] = 'Failed to delete article.';
            }
        }
    }

    header('Location: admin.php');
    exit();
}

$articles = $articleModel->getAllArticles();
$users = $userModel->findAll();

$pageTitle = "Admin Panel";
ob_start();
?>

<div class="max-w-7xl mx-auto">
    <div class="gradient-bg text-white py-8 rounded-2xl mb-8">
        <div class="text-center">
            <div class="text-4xl mb-4 bounce-animation">
                <i class="fas fa-crown"></i>
            </div>
            <h1 class="text-3xl font-kid mb-2">Admin Panel</h1>
            <p class="text-blue-200">Manage articles and users</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
            <div class="text-3xl text-blue-500 mb-2">
                <i class="fas fa-newspaper"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800"><?php echo count($articles); ?></h3>
            <p class="text-gray-600">Total Articles</p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
            <div class="text-3xl text-green-500 mb-2">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800"><?php echo count(array_filter($articles, function($a) { return $a['status'] === 'published'; })); ?></h3>
            <p class="text-gray-600">Published</p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
            <div class="text-3xl text-yellow-500 mb-2">
                <i class="fas fa-edit"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800"><?php echo count(array_filter($articles, function($a) { return $a['status'] === 'draft'; })); ?></h3>
            <p class="text-gray-600">Drafts</p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
            <div class="text-3xl text-purple-500 mb-2">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800"><?php echo count($users); ?></h3>
            <p class="text-gray-600">Total Users</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-kid text-gray-800">
                <i class="fas fa-newspaper mr-2 text-blue-500"></i>Articles Management
            </h2>
            <div class="flex space-x-2">
                <button onclick="toggleView('published')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-300">
                    <i class="fas fa-eye mr-2"></i>Published
                </button>
                <button onclick="toggleView('draft')" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition-colors duration-300">
                    <i class="fas fa-edit mr-2"></i>Drafts
                </button>
                <button onclick="toggleView('all')" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300">
                    <i class="fas fa-list mr-2"></i>All
                </button>
            </div>
        </div>

        <?php if (empty($articles)): ?>
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-newspaper text-4xl mb-4"></i>
                <p>No articles found</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Title</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Author</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Created</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $article): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50 article-row" data-status="<?php echo $article['status']; ?>">
                                <td class="py-4 px-4">
                                    <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($article['title']); ?></div>
                                    <?php if ($article['excerpt']): ?>
                                        <div class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars(substr($article['excerpt'], 0, 100)) . (strlen($article['excerpt']) > 100 ? '...' : ''); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-user mr-2 text-gray-400"></i>
                                        <span><?php echo htmlspecialchars($article['first_name'] . ' ' . $article['last_name']); ?></span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo $article['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                        <?php echo ucfirst($article['status']); ?>
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-gray-600">
                                    <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex space-x-2">
                                        <a href="article.php?id=<?php echo $article['id']; ?>" class="text-blue-600 hover:text-blue-800 transition-colors duration-300">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button onclick="deleteArticle(<?php echo $article['id']; ?>, '<?php echo addslashes($article['title']); ?>')" class="text-red-600 hover:text-red-800 transition-colors duration-300">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-kid text-gray-800 mb-6">
            <i class="fas fa-users mr-2 text-purple-500"></i>Users Management
        </h2>

        <?php if (empty($users)): ?>
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-users text-4xl mb-4"></i>
                <p>No users found</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Name</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Username</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Email</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Role</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-4 px-4">
                                    <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-at mr-2 text-gray-400"></i>
                                        <span><?php echo htmlspecialchars($user['username']); ?></span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-gray-600">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'; ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-gray-600">
                                    <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full">
            <div class="text-center mb-6">
                <div class="text-4xl text-red-600 mb-4">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h2 class="text-2xl font-kid text-gray-800">Delete Article</h2>
                <p class="text-gray-600">Are you sure you want to delete this article?</p>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <p class="text-red-800 font-semibold" id="articleTitle"></p>
                <p class="text-red-600 text-sm mt-2">The author will be notified about this deletion.</p>
            </div>

            <form id="deleteForm" method="POST">
                <input type="hidden" name="action" value="delete_article">
                <input type="hidden" name="article_id" id="articleId">

                <div class="flex space-x-4">
                    <button type="button" onclick="closeDeleteModal()" class="flex-1 bg-gray-600 text-white py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition-colors duration-300 font-semibold">
                        Delete Article
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleView(status) {
    const rows = document.querySelectorAll('.article-row');

    rows.forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function deleteArticle(articleId, articleTitle) {
    document.getElementById('articleId').value = articleId;
    document.getElementById('articleTitle').textContent = articleTitle;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>

<?php
$content = ob_get_clean();
include 'templates/layout.php';
?>