<?php
require_once 'classes/Auth.php';
require_once 'models/Article.php';
require_once 'models/EditRequest.php';
require_once 'models/Notification.php';
require_once 'models/Category.php';

$auth = new Auth();
$auth->requireLogin();

$articleModel = new Article();
$editRequestModel = new EditRequest();
$notificationModel = new Notification();
$categoryModel = new Category();

$user = $auth->getCurrentUser();

$userArticles = $articleModel->getArticlesByAuthor($user['id'], 5);
$unreadNotifications = $notificationModel->getUnreadCount($user['id']);

// Category logic (admin only)
if ($user['role'] === 'admin') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_category'])) {
        $newCategory = trim($_POST['new_category']);
        if (!empty($newCategory)) {
            $categoryModel->create($newCategory);
            header("Location: dashboard.php");
            exit;
        }
    }

    $categories = $categoryModel->getAll();
} else {
    $categories = [];
}

if ($user['role'] === 'writer') {
    $pendingRequests = $editRequestModel->getPendingRequestsByRequester($user['id']);
    $incomingRequestsForAuthor = $editRequestModel->getPendingRequestsForAuthor($user['id']);
    $sharedArticles = $editRequestModel->getSharedArticlesForUser($user['id']);
} else {
    $pendingRequests = [];
    $incomingRequestsForAuthor = [];
    $sharedArticles = [];
}

$pageTitle = "Dashboard";
ob_start();
?>

<div class="max-w-7xl mx-auto">
    <div class="gradient-bg text-white py-8 rounded-2xl mb-8">
        <div class="text-center">
            <div class="text-4xl mb-4 bounce-animation">
                <i class="fas fa-tachometer-alt"></i>
            </div>
            <h1 class="text-3xl font-kid mb-2">Welcome back, <?php echo htmlspecialchars($user['first_name']); ?>!</h1>
            <p class="text-blue-200">Here's what's happening in your School Times account</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
            <div class="text-3xl text-blue-500 mb-2">
                <i class="fas fa-newspaper"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800"><?php echo count($userArticles); ?></h3>
            <p class="text-gray-600">Your Articles</p>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
            <div class="text-3xl text-yellow-500 mb-2">
                <i class="fas fa-bell"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800"><?php echo $unreadNotifications; ?></h3>
            <p class="text-gray-600">Unread Notifications</p>
        </div>

        <?php if ($user['role'] === 'writer'): ?>
        <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
            <div class="text-3xl text-green-500 mb-2">
                <i class="fas fa-share-alt"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800"><?php echo count($sharedArticles); ?></h3>
            <p class="text-gray-600">Shared Articles</p>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-2xl p-6 shadow-lg text-center card-hover">
            <div class="text-3xl text-purple-500 mb-2">
                <i class="fas fa-crown"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800">Admin</h3>
            <p class="text-gray-600">Administrator</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-kid text-gray-800">
                    <i class="fas fa-newspaper mr-2 text-blue-500"></i>Your Articles
                </h2>
                <?php if ($user['role'] === 'writer'): ?>
                    <a href="create_article.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300">
                        <i class="fas fa-plus mr-2"></i>New Article
                    </a>
                <?php endif; ?>
            </div>

            <?php if (empty($userArticles)): ?>
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-newspaper text-4xl mb-4"></i>
                    <p>No articles yet</p>
                    <?php if ($user['role'] === 'writer'): ?>
                        <a href="create_article.php" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Create your first article</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($userArticles as $article): ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors duration-300">
                            <h3 class="font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars($article['title']); ?></h3>
                            <div class="flex items-center justify-between text-sm text-gray-500">
                                <span class="flex items-center">
                                    <i class="fas fa-calendar mr-1"></i>
                                    <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
                                </span>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo $article['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                    <?php echo ucfirst($article['status']); ?>
                                </span>
                            </div>

                            <?php if (!empty($article['category_name'])): ?>
                                <p class="mt-2 text-sm text-blue-600">
                                    <i class="fas fa-folder-open mr-1"></i>
                                    Category: <?php echo htmlspecialchars($article['category_name']); ?>
                                </p>
                            <?php endif; ?>

                            <div class="mt-3 flex space-x-2">
                                <a href="article.php?id=<?php echo $article['id']; ?>" class="text-blue-600 hover:text-blue-800 text-sm">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>
                                <a href="edit_article.php?id=<?php echo $article['id']; ?>" class="text-green-600 hover:text-green-800 text-sm">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-6">
                    <a href="my_articles.php" class="text-blue-600 hover:text-blue-800 font-semibold">
                        View All Articles <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h2 class="text-2xl font-kid text-gray-800 mb-6">
                <i class="fas fa-bolt mr-2 text-yellow-500"></i>Quick Actions
            </h2>

            <div class="space-y-4">
                <?php if ($user['role'] === 'writer'): ?>
                    <a href="create_article.php" class="block w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors duration-300 text-center font-semibold">
                        <i class="fas fa-plus-circle mr-2"></i>Write New Article
                    </a>

                    <a href="shared_articles.php" class="block w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 transition-colors duration-300 text-center font-semibold">
                        <i class="fas fa-share-alt mr-2"></i>View Shared Articles
                    </a>

                    <a href="notifications.php" class="block w-full bg-yellow-600 text-white py-3 px-4 rounded-lg hover:bg-yellow-700 transition-colors duration-300 text-center font-semibold">
                        <i class="fas fa-bell mr-2"></i>View Notifications
                        <?php if ($unreadNotifications > 0): ?>
                            <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1"><?php echo $unreadNotifications; ?></span>
                        <?php endif; ?>
                    </a>
                <?php else: ?>
                    <a href="admin.php" class="block w-full bg-purple-600 text-white py-3 px-4 rounded-lg hover:bg-purple-700 transition-colors duration-300 text-center font-semibold">
                        <i class="fas fa-cog mr-2"></i>Admin Panel
                    </a>

                    <a href="notifications.php" class="block w-full bg-yellow-600 text-white py-3 px-4 rounded-lg hover:bg-yellow-700 transition-colors duration-300 text-center font-semibold">
                        <i class="fas fa-bell mr-2"></i>View Notifications
                        <?php if ($unreadNotifications > 0): ?>
                            <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1"><?php echo $unreadNotifications; ?></span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>

                <a href="profile.php" class="block w-full bg-gray-600 text-white py-3 px-4 rounded-lg hover:bg-gray-700 transition-colors duration-300 text-center font-semibold">
                    <i class="fas fa-user mr-2"></i>Edit Profile
                </a>
            </div>
        </div>
    </div>

    <?php if ($user['role'] === 'admin'): ?>
    <!-- Category Management -->
    <div class="mt-8 bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-2xl font-kid text-gray-800 mb-6">
            <i class="fas fa-folder-open mr-2 text-blue-600"></i>Manage Categories
        </h2>

        <!-- Add Category Form -->
        <form method="POST" class="flex space-x-2 mb-4">
            <input type="text" name="new_category" placeholder="Enter new category"
                   class="flex-1 border rounded-lg px-3 py-2 focus:ring focus:ring-blue-300" required>
            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300">
                <i class="fas fa-plus mr-1"></i>Add
            </button>
        </form>

        <!-- List of Categories -->
        <?php if (!empty($categories)): ?>
            <ul class="space-y-2">
                <?php foreach ($categories as $cat): ?>
                    <li class="px-3 py-2 border rounded-lg bg-gray-50 flex justify-between items-center">
                        <span><?php echo htmlspecialchars($cat['name']); ?></span>
                        <!-- Future: Edit/Delete buttons -->
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="text-gray-500">No categories yet.</p>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($user['role'] === 'writer'): ?>
    <!-- Pending Requests Section -->
    <div class="mt-8 bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-kid text-gray-800">
                <i class="fas fa-paper-plane mr-2 text-blue-500"></i>Pending Requests You Sent
            </h2>
            <span class="text-sm text-gray-500"><?php echo count($pendingRequests); ?> total</span>
        </div>

        <div class="space-y-4">
            <?php if (empty($pendingRequests)): ?>
                <div class="text-center py-6 text-gray-500">
                    <i class="fas fa-inbox text-2xl mb-2"></i>
                    <div>No pending requests</div>
                </div>
            <?php else: ?>
                <?php foreach ($pendingRequests as $request): ?>
                    <div class="border border-orange-200 bg-orange-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($request['article_title']); ?></h3>
                        <p class="text-sm text-gray-600 mb-1">Requested to: <?php echo htmlspecialchars($request['first_name'] . ' ' . $request['last_name']); ?></p>
                        <p class="text-sm text-gray-500">Status: <span class="text-orange-600 font-semibold">Pending</span></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Incoming Requests Section -->
    <div class="mt-8 bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-kid text-gray-800">
                <i class="fas fa-inbox mr-2 text-purple-500"></i>Incoming Requests For Your Articles
            </h2>
            <span class="text-sm text-gray-500"><?php echo count($incomingRequestsForAuthor); ?> total</span>
        </div>

        <div class="space-y-4">
            <?php if (empty($incomingRequestsForAuthor)): ?>
                <div class="text-center py-6 text-gray-500">
                    <i class="fas fa-inbox text-2xl mb-2"></i>
                    <div>No incoming requests</div>
                </div>
            <?php else: ?>
                <?php foreach ($incomingRequestsForAuthor as $request): ?>
                    <div class="border border-indigo-200 bg-indigo-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($request['article_title']); ?></h3>
                        <p class="text-sm text-gray-600 mb-2">Requested by: <?php echo htmlspecialchars($request['first_name'] . ' ' . $request['last_name']); ?></p>
                        <div class="flex items-center space-x-2">
                            <form method="POST" action="notifications.php" class="inline">
                                <input type="hidden" name="action" value="accept_request">
                                <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                <input type="hidden" name="redirect" value="dashboard.php">
                                <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 transition-colors duration-300 text-sm font-semibold">
                                    <i class="fas fa-check mr-1"></i>Accept
                                </button>
                            </form>
                            <form method="POST" action="notifications.php" class="inline">
                                <input type="hidden" name="action" value="reject_request">
                                <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                <input type="hidden" name="redirect" value="dashboard.php">
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 transition-colors duration-300 text-sm font-semibold">
                                    <i class="fas fa-times mr-1"></i>Reject
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include 'templates/layout.php';
?>