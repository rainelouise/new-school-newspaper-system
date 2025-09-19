<?php
require_once 'classes/Auth.php';
require_once 'models/Article.php';

$auth = new Auth();
$articleModel = new Article();

$search = $_GET['search'] ?? '';

if ($search) {
    $articles = $articleModel->searchArticles($search);
} else {
    $articles = $articleModel->getPublishedArticles();
}

$pageTitle = "All Articles";
ob_start();
?>

<div class="max-w-6xl mx-auto">
    <div class="gradient-bg text-white py-8 rounded-2xl mb-8">
        <div class="text-center">
            <div class="text-4xl mb-4 bounce-animation">
                <i class="fas fa-list"></i>
            </div>
            <h1 class="text-3xl font-kid mb-2">All Articles</h1>
            <p class="text-blue-200">Discover stories from our school community</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <form method="GET" class="flex items-center space-x-4">
            <div class="flex-1">
                <input type="text" name="search" placeholder="Search articles..."
                       value="<?php echo htmlspecialchars($search); ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                <i class="fas fa-search mr-2"></i>Search
            </button>
            <?php if ($search): ?>
                <a href="articles.php" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold">
                    <i class="fas fa-times mr-2"></i>Clear
                </a>
            <?php endif; ?>
        </form>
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
                <?php echo $search ? 'Try a different search term.' : 'Be the first to share your story with the school community!'; ?>
            </p>
            <?php if (!$search && $auth->isWriter()): ?>
                <a href="create_article.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                    <i class="fas fa-plus-circle mr-2"></i>Write Your First Article
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($articles as $article): ?>
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover">
                    <?php if ($article['image_path']): ?>
                        <div class="h-48 bg-cover bg-center" style="background-image: url('<?php echo htmlspecialchars($article['image_path']); ?>')"></div>
                    <?php else: ?>
                        <div class="h-48 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-4xl"></i>
                        </div>
                    <?php endif; ?>

                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3 line-clamp-2 flex items-center">
    <?php echo htmlspecialchars($article['title']); ?>
    <?php if (!empty($article['category_name'])): ?>
        <span class="ml-2 inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded-full">
            <i class="fas fa-folder-open mr-1"></i>
            <?php echo htmlspecialchars($article['category_name']); ?>
        </span>
    <?php endif; ?>
</h3>

                        <?php if ($article['excerpt']): ?>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                <?php echo htmlspecialchars($article['excerpt']); ?>
                            </p>
                        <?php endif; ?>

                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-user mr-2"></i>
                                <span><?php echo htmlspecialchars($article['first_name'] . ' ' . $article['last_name']); ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-2"></i>
                                <span><?php echo date('M j, Y', strtotime($article['created_at'])); ?></span>
                            </div>
                        </div>

                        <a href="article.php?id=<?php echo $article['id']; ?>" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                            <i class="fas fa-eye mr-2"></i>Read More
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-8">
            <a href="index.php" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<?php
$content = ob_get_clean();
include 'templates/layout.php';
?>