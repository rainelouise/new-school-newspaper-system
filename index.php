<?php
require_once 'classes/Auth.php';
require_once 'models/Article.php';

$auth = new Auth();
$articleModel = new Article();

$articles = $articleModel->getPublishedArticles(10);

$pageTitle = "Home";
ob_start();
?>

<section class="gradient-bg text-white py-16 rounded-2xl mb-12">
    <div class="text-center">
        <div class="text-6xl mb-4 bounce-animation">
            <i class="fas fa-newspaper"></i>
        </div>
        <h1 class="text-5xl font-kid mb-4">Welcome to School Times!</h1>
        <p class="text-xl text-pink-200 mb-8">Your daily source for school news, events, and stories</p>
        <?php if (!$auth->isLoggedIn()): ?>
            <div class="space-x-4">
                <a href="register.php" class="bg-pink-200 text-pink-800 px-8 py-3 rounded-lg hover:bg-pink-300 transition-colors duration-300 font-semibold text-lg">
                    <i class="fas fa-user-plus mr-2"></i>Join Our Community
                </a>
                <a href="login.php" class="bg-white text-pink-600 px-8 py-3 rounded-lg hover:bg-pink-50 transition-colors duration-300 font-semibold text-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="mb-12">
    <div class="flex items-center mb-8">
        <div class="text-3xl mr-4">
            <i class="fas fa-star text-pink-400"></i>
        </div>
        <h2 class="text-3xl font-kid text-gray-800">Latest Articles</h2>
    </div>

    <?php if (empty($articles)): ?>
        <div class="text-center py-12 bg-white rounded-2xl shadow-lg">
            <div class="text-6xl text-gray-300 mb-4">
                <i class="fas fa-newspaper"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-600 mb-2">No Articles Yet</h3>
            <p class="text-gray-500 mb-6">Be the first to share your story with the school community!</p>
            <?php if ($auth->isWriter()): ?>
                <a href="create_article.php" class="bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700 transition-colors duration-300 font-semibold">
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
                        <div class="h-48 bg-gradient-to-br from-pink-400 to-pink-600 flex items-center justify-center">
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

                        <a href="article.php?id=<?php echo $article['id']; ?>" class="block w-full bg-pink-600 text-white text-center py-2 rounded-lg hover:bg-pink-700 transition-colors duration-300 font-semibold">
                            <i class="fas fa-eye mr-2"></i>Read More
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-8">
            <a href="articles.php" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold">
                <i class="fas fa-list mr-2"></i>View All Articles
            </a>
        </div>
    <?php endif; ?>
</section>

<section class="mb-12">
    <div class="flex items-center mb-8">
        <div class="text-3xl mr-4">
            <i class="fas fa-magic text-pink-500"></i>
        </div>
        <h2 class="text-3xl font-kid text-gray-800">Why Choose School Times?</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white rounded-2xl p-8 shadow-lg text-center card-hover">
            <div class="text-4xl text-pink-500 mb-4">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Community Driven</h3>
            <p class="text-gray-600">Written by students, for students. Share your stories and connect with your school community.</p>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-lg text-center card-hover">
            <div class="text-4xl text-pink-400 mb-4">
                <i class="fas fa-clock"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Always Fresh</h3>
            <p class="text-gray-600">Get the latest news and updates as they happen. Stay informed about school events and activities.</p>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-lg text-center card-hover">
            <div class="text-4xl text-pink-300 mb-4">
                <i class="fas fa-heart"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Kid Friendly</h3>
            <p class="text-gray-600">Designed with students in mind. Easy to use, colorful, and fun to navigate.</p>
        </div>
    </div>
</section>

<?php if (!$auth->isLoggedIn()): ?>
<section class="gradient-bg text-white py-12 rounded-2xl text-center">
    <h2 class="text-3xl font-kid mb-4">Ready to Join Our News Team?</h2>
    <p class="text-xl text-pink-200 mb-8">Start writing articles, sharing stories, and connecting with your school community today!</p>
    <div class="space-x-4">
        <a href="register.php" class="bg-pink-200 text-pink-800 px-8 py-3 rounded-lg hover:bg-pink-300 transition-colors duration-300 font-semibold text-lg">
            <i class="fas fa-user-plus mr-2"></i>Sign Up Now
        </a>
        <a href="login.php" class="bg-white text-pink-600 px-8 py-3 rounded-lg hover:bg-pink-50 transition-colors duration-300 font-semibold text-lg">
            <i class="fas fa-sign-in-alt mr-2"></i>Login
        </a>
    </div>
</section>
<?php endif; ?>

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