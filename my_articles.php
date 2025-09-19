<?php
require_once 'classes/Auth.php';
require_once 'models/Article.php';

$auth = new Auth();
$auth->requireLogin();

$articleModel = new Article();
$user = $auth->getCurrentUser();

$search = $_GET['search'] ?? '';

if ($search) {
    $allArticles = $articleModel->getArticlesByAuthor($user['id']);
    $articles = array_filter($allArticles, function($article) use ($search) {
        return stripos($article['title'], $search) !== false ||
               stripos($article['content'], $search) !== false ||
               stripos($article['excerpt'], $search) !== false;
    });
} else {
    $articles = $articleModel->getArticlesByAuthor($user['id']);
}

$pageTitle = "My Articles";
ob_start();
?>

<div class="max-w-6xl mx-auto">
    <div class="gradient-bg text-white py-8 rounded-2xl mb-8">
        <div class="text-center">
            <div class="text-4xl mb-4 bounce-animation">
                <i class="fas fa-user-edit"></i>
            </div>
            <h1 class="text-3xl font-kid mb-2">My Articles</h1>
            <p class="text-blue-200">Manage and view all your articles</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0 md:space-x-4">
            <form method="GET" class="flex items-center space-x-4 flex-1">
                <div class="flex-1">
                    <input type="text" name="search" placeholder="Search your articles..."
                           value="<?php echo htmlspecialchars($search); ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
                <?php if ($search): ?>
                    <a href="my_articles.php" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold">
                        <i class="fas fa-times mr-2"></i>Clear
                    </a>
                <?php endif; ?>
            </form>

            <?php if ($user['role'] === 'writer'): ?>
                <a href="create_article.php" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors duration-300 font-semibold">
                    <i class="fas fa-plus-circle mr-2"></i>New Article
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($search): ?>
        <div class="mb-6">
            <p class="text-gray-600">
                Search results for "<strong><?php echo htmlspecialchars($search); ?></strong>"
                (<?php echo count($articles); ?> articles found)
            </p>
        </div>
    <?php endif; ?>

    <?php if (empty($articles)): ?>
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <div class="text-6xl text-gray-300 mb-6">
                <i class="fas fa-newspaper"></i>
            </div>
            <h2 class="text-2xl font-semibold text-gray-600 mb-4">
                <?php echo $search ? 'No Articles Found' : 'No Articles Yet'; ?>
            </h2>
            <p class="text-gray-500 mb-8">
                <?php echo $search ? 'Try a different search term.' : 'Start writing your first article to share with the school community!'; ?>
            </p>
            <?php if (!$search && $user['role'] === 'writer'): ?>
                <a href="create_article.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                    <i class="fas fa-plus-circle mr-2"></i>Write Your First Article
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="space-y-6">
            <?php foreach ($articles as $article): ?>
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <h3 class="text-2xl font-semibold text-gray-800 mb-2">
                                    <?php echo htmlspecialchars($article['title']); ?>
                                </h3>

                                <?php if ($article['excerpt']): ?>
                                    <p class="text-gray-600 mb-4">
                                        <?php echo htmlspecialchars($article['excerpt']); ?>
                                    </p>
                                <?php endif; ?>

                                <div class="flex items-center space-x-6 text-sm text-gray-500 mb-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar mr-2"></i>
                                        <span>Created: <?php echo date('M j, Y', strtotime($article['created_at'])); ?></span>
                                    </div>
                                    <?php if ($article['updated_at'] !== $article['created_at']): ?>
                                        <div class="flex items-center">
                                            <i class="fas fa-edit mr-2"></i>
                                            <span>Updated: <?php echo date('M j, Y', strtotime($article['updated_at'])); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="ml-4">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo $article['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                    <?php echo ucfirst($article['status']); ?>
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex space-x-3">
                                <a href="article.php?id=<?php echo $article['id']; ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                                    <i class="fas fa-eye mr-2"></i>View
                                </a>
                                <a href="edit_article.php?id=<?php echo $article['id']; ?>" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-300 font-semibold">
                                    <i class="fas fa-edit mr-2"></i>Edit
                                </a>
                            </div>

                            <div class="text-sm text-gray-500">
                                <?php if ($article['status'] === 'draft'): ?>
                                    <i class="fas fa-clock mr-1"></i>Draft
                                <?php else: ?>
                                    <i class="fas fa-check-circle mr-1"></i>Published
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="flex justify-between items-center mt-8">
            <a href="dashboard.php" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>

            <?php if ($user['role'] === 'writer'): ?>
                <a href="create_article.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                    <i class="fas fa-plus-circle mr-2"></i>Create New Article
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include 'templates/layout.php';
?>