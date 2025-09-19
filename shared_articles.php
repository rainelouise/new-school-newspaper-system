<?php
require_once 'classes/Auth.php';
require_once 'models/EditRequest.php';

$auth = new Auth();
$auth->requireWriter();

$editRequestModel = new EditRequest();
$user = $auth->getCurrentUser();

$sharedArticles = $editRequestModel->getSharedArticlesForUser($user['id']);

$pageTitle = "Shared Articles";
ob_start();
?>

<div class="max-w-6xl mx-auto">
    <div class="gradient-bg text-white py-8 rounded-2xl mb-8">
        <div class="text-center">
            <div class="text-4xl mb-4 bounce-animation">
                <i class="fas fa-share-alt"></i>
            </div>
            <h1 class="text-3xl font-kid mb-2">Shared Articles</h1>
            <p class="text-blue-200">Articles you have edit access to</p>
        </div>
    </div>

    <?php if (empty($sharedArticles)): ?>
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <div class="text-6xl text-gray-300 mb-6">
                <i class="fas fa-share-alt"></i>
            </div>
            <h2 class="text-2xl font-semibold text-gray-600 mb-4">No Shared Articles Yet</h2>
            <p class="text-gray-500 mb-8">You don't have edit access to any articles yet. Browse articles and request edit access from their authors.</p>
            <div class="space-x-4">
                <a href="articles.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                    <i class="fas fa-list mr-2"></i>Browse All Articles
                </a>
                <a href="dashboard.php" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($sharedArticles as $article): ?>
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover">
                    <?php if ($article['image_path']): ?>
                        <div class="h-48 bg-cover bg-center" style="background-image: url('<?php echo htmlspecialchars($article['image_path']); ?>')"></div>
                    <?php else: ?>
                        <div class="h-48 bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-4xl"></i>
                        </div>
                    <?php endif; ?>

                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                <i class="fas fa-edit mr-1"></i>Edit Access
                            </span>
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-calendar mr-1"></i>
                                <?php echo date('M j, Y', strtotime($article['granted_at'])); ?>
                            </span>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-800 mb-3 line-clamp-2">
                            <?php echo htmlspecialchars($article['title']); ?>
                        </h3>

                        <?php if ($article['excerpt']): ?>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                <?php echo htmlspecialchars($article['excerpt']); ?>
                            </p>
                        <?php endif; ?>

                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <i class="fas fa-user mr-2"></i>
                            <span>By <?php echo htmlspecialchars($article['first_name'] . ' ' . $article['last_name']); ?></span>
                        </div>

                        <div class="flex space-x-2">
                            <a href="article.php?id=<?php echo $article['id']; ?>" class="flex-1 bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                                <i class="fas fa-eye mr-2"></i>View
                            </a>
                            <a href="edit_article.php?id=<?php echo $article['id']; ?>" class="flex-1 bg-green-600 text-white text-center py-2 rounded-lg hover:bg-green-700 transition-colors duration-300 font-semibold">
                                <i class="fas fa-edit mr-2"></i>Edit
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-8">
            <a href="dashboard.php" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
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