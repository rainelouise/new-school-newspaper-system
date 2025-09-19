<?php
require_once 'classes/Auth.php';
require_once 'models/Article.php';
require_once 'models/EditRequest.php';
require_once 'classes/ImageUploader.php';

$auth = new Auth();
$articleModel = new Article();
$editRequestModel = new EditRequest();
$imageUploader = new ImageUploader();

$articleId = $_GET['id'] ?? null;

if (!$articleId) {
    header('Location: index.php');
    exit();
}

$article = $articleModel->getArticleWithAuthor($articleId);

if (!$article) {
    header('Location: index.php');
    exit();
}

$user = $auth->getCurrentUser();
$canEdit = false;
$canRequestEdit = false;
$hasPendingEditRequest = false;

if ($user) {
    if ($article['author_id'] == $user['id']) {
        $canEdit = true;
    } elseif ($editRequestModel->hasEditAccess($articleId, $user['id'])) {
        $canEdit = true;
    } elseif ($user['role'] === 'writer' && $article['author_id'] != $user['id']) {
        $canRequestEdit = true;
        $hasPendingEditRequest = $editRequestModel->hasPendingRequestForArticle($user['id'], $articleId);
    }
}

$pageTitle = $article['title'];
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <!-- Article Header -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
        <?php if ($article['image_path']): ?>
            <div class="h-64 md:h-96 bg-cover bg-center" style="background-image: url('<?php echo htmlspecialchars($article['image_path']); ?>')"></div>
        <?php else: ?>
            <div class="h-64 md:h-96 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                <i class="fas fa-newspaper text-white text-6xl"></i>
            </div>
        <?php endif; ?>

        <div class="p-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 flex items-center">
    <?php echo htmlspecialchars($article['title']); ?>
    <?php if (!empty($article['category_name'])): ?>
        <span class="ml-3 inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">
            <i class="fas fa-folder-open mr-1"></i>
            <?php echo htmlspecialchars($article['category_name']); ?>
        </span>
    <?php endif; ?>
</h1>

            <div class="flex items-center justify-between text-gray-600 mb-6">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <i class="fas fa-user mr-2"></i>
                        <span><?php echo htmlspecialchars($article['first_name'] . ' ' . $article['last_name']); ?></span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-calendar mr-2"></i>
                        <span><?php echo date('F j, Y', strtotime($article['created_at'])); ?></span>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <?php if ($canEdit): ?>
                        <a href="edit_article.php?id=<?php echo $article['id']; ?>" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-300">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                    <?php endif; ?>

                    <?php if ($canRequestEdit): ?>
                        <?php if ($hasPendingEditRequest): ?>
                            <span id="editRequestStatus" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg cursor-not-allowed">
                                <i class="fas fa-hourglass-half mr-2"></i>Request Pending
                            </span>
                        <?php else: ?>
                            <button id="editRequestButton" onclick="requestEditAccess(<?php echo $article['id']; ?>)" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300">
                                <i class="fas fa-hand-paper mr-2"></i>Request Edit Access
                            </button>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($article['excerpt']): ?>
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                    <p class="text-gray-700 italic"><?php echo htmlspecialchars($article['excerpt']); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
        <div class="prose max-w-none">
            <?php echo nl2br(htmlspecialchars($article['content'])); ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="index.php" class="text-blue-600 hover:text-blue-800 transition-colors duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Home
                </a>
                <a href="articles.php" class="text-green-600 hover:text-green-800 transition-colors duration-300">
                    <i class="fas fa-list mr-2"></i>All Articles
                </a>
            </div>

            <div class="flex items-center space-x-2">
                <button onclick="shareArticle()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors duration-300">
                    <i class="fas fa-share mr-2"></i>Share
                </button>
            </div>
        </div>
    </div>
</div>

<div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-3"></div>

<script>
function showToast(type, message) {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const wrapper = document.createElement('div');
    const base = 'max-w-sm w-full shadow-lg rounded-lg px-4 py-3 flex items-start transition-opacity duration-300';
    const styles = type === 'success'
        ? 'bg-green-600 text-white'
        : type === 'error'
        ? 'bg-red-600 text-white'
        : 'bg-gray-800 text-white';
    const icon = type === 'success'
        ? '<i class="fas fa-check-circle mr-3 mt-0.5"></i>'
        : type === 'error'
        ? '<i class="fas fa-exclamation-circle mr-3 mt-0.5"></i>'
        : '<i class="fas fa-info-circle mr-3 mt-0.5"></i>';

    wrapper.className = base + ' ' + styles;
    wrapper.innerHTML = icon + '<div class="flex-1">' + message + '</div>' +
        '<button aria-label="Close" class="ml-4 opacity-80 hover:opacity-100"><i class="fas fa-times"></i></button>';

    const closeBtn = wrapper.querySelector('button');
    const remove = () => {
        wrapper.style.opacity = '0';
        setTimeout(() => wrapper.remove(), 300);
    };
    closeBtn.addEventListener('click', remove);
    container.appendChild(wrapper);
    setTimeout(remove, 3500);
}

function requestEditAccess(articleId) {
    const button = document.getElementById('editRequestButton');
    if (button) {
        button.disabled = true;
        button.classList.add('opacity-70');
    }

    fetch('api/request_edit.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            article_id: articleId
        })
    })
    .then(async response => {
        const text = await response.text();
        try {
            return JSON.parse(text);
        } catch (e) {
            throw new Error(text || 'Invalid server response');
        }
    })
    .then(data => {
        if (data.success) {
            const container = button.parentElement;
            if (container) {
                const span = document.createElement('span');
                span.id = 'editRequestStatus';
                span.className = 'bg-gray-200 text-gray-700 px-4 py-2 rounded-lg cursor-not-allowed';
                span.innerHTML = '<i class="fas fa-hourglass-half mr-2"></i>Request Pending';
                container.replaceChild(span, button);
            }
            showToast('success', 'Edit request sent successfully to the author.');
        } else {
            if (button) {
                button.disabled = false;
                button.classList.remove('opacity-70');
            }
            showToast('error', 'Failed to send edit request: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (button) {
            button.disabled = false;
            button.classList.remove('opacity-70');
        }
        showToast('error', 'An error occurred. Please try again.');
    });
}

function shareArticle() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo addslashes($article['title']); ?>',
            text: '<?php echo addslashes($article['excerpt'] ?? ''); ?>',
            url: window.location.href
        });
    } else {
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('Article URL copied to clipboard!');
        });
    }
}

</script>

<?php
$content = ob_get_clean();
include 'templates/layout.php';
?>