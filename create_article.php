<?php
require_once 'classes/Auth.php';
require_once 'models/Article.php';
require_once 'classes/ImageUploader.php';

// NEW: load categories
require_once 'models/Category.php';

$auth = new Auth();
$auth->requireWriter();

$articleModel = new Article();
$imageUploader = new ImageUploader();
$categoryModel = new Category(); // NEW
$user = $auth->getCurrentUser();

$error = '';
$success = '';

// fetch categories for dropdown
$categories = $categoryModel->getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $status = $_POST['status'] ?? 'draft';
    $category_id = $_POST['category_id'] ?? null; // NEW

    if (empty($title) || empty($content)) {
        $error = 'Title and content are required';
    } elseif (empty($category_id)) {
        $error = 'Please select a category';
    } else {
        $articleData = [
            'title' => $title,
            'content' => $content,
            'excerpt' => $excerpt,
            'author_id' => $user['id'],
            'status' => $status,
            'category_id' => $category_id // NEW
        ];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $imageUploader->uploadImage($_FILES['image']);
            if ($uploadResult['success']) {
                $articleData['image_path'] = $uploadResult['path'];
            } else {
                $error = $uploadResult['message'];
            }
        }

        if (empty($error)) {
            if ($articleModel->create($articleData)) {
                $_SESSION['success_message'] = 'Article created successfully!';
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Failed to create article. Please try again.';
            }
        }
    }
}

$pageTitle = "Create Article";
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-8">
            <div class="text-5xl text-green-600 mb-4 bounce-animation">
                <i class="fas fa-pen-fancy"></i>
            </div>
            <h1 class="text-3xl font-kid text-gray-800 mb-2">Write Your Article</h1>
            <p class="text-gray-600">Share your story with the school community</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-heading mr-2"></i>Article Title
                </label>
                <input type="text" id="title" name="title" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                       placeholder="Enter your article title"
                       value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
            </div>

            <div>
                <label for="excerpt" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-quote-left mr-2"></i>Article Excerpt (Optional)
                </label>
                <textarea id="excerpt" name="excerpt" rows="3"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                          placeholder="Brief description of your article..."><?php echo htmlspecialchars($_POST['excerpt'] ?? ''); ?></textarea>
            </div>

            <!-- NEW: Category dropdown -->
            <div>
                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-folder-open mr-2"></i>Article Category
                </label>
                <select id="category_id" name="category_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    <option value="">-- Select a Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"
                            <?php echo ($_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- END NEW -->

            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-image mr-2"></i>Article Image (Optional)
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors duration-300">
                    <input type="file" id="image" name="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                    <label for="image" class="cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600 mb-2">Click to upload an image</p>
                        <p class="text-sm text-gray-500">PNG, JPG, GIF up to 5MB</p>
                    </label>
                    <div id="image-preview" class="hidden mt-4">
                        <img id="preview-img" class="max-w-full h-48 object-cover rounded-lg mx-auto">
                        <button type="button" onclick="removeImage()" class="mt-2 text-red-600 hover:text-red-800">
                            <i class="fas fa-trash mr-1"></i>Remove Image
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left mr-2"></i>Article Content
                </label>
                <textarea id="content" name="content" rows="15" required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                          placeholder="Write your article content here..."><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
            </div>

            <div>
                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-eye mr-2"></i>Publish Status
                </label>
                <select id="status" name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    <option value="draft" <?php echo ($_POST['status'] ?? 'draft') === 'draft' ? 'selected' : ''; ?>>Save as Draft</option>
                    <option value="published" <?php echo ($_POST['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Publish Now</option>
                </select>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="flex-1 bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition-colors duration-300 font-semibold text-lg">
                    <i class="fas fa-save mr-2"></i>Save Article
                </button>
                <a href="dashboard.php" class="flex-1 bg-gray-600 text-white py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold text-lg text-center">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="mt-8 bg-blue-50 rounded-2xl p-6">
        <h3 class="text-lg font-semibold text-blue-800 mb-4">
            <i class="fas fa-lightbulb mr-2"></i>Writing Tips
        </h3>
        <ul class="space-y-2 text-blue-700">
            <li><i class="fas fa-check mr-2"></i>Use a catchy title that grabs attention</li>
            <li><i class="fas fa-check mr-2"></i>Write a clear introduction in your first paragraph</li>
            <li><i class="fas fa-check mr-2"></i>Use short paragraphs for better readability</li>
            <li><i class="fas fa-check mr-2"></i>Include relevant images to make your article more engaging</li>
            <li><i class="fas fa-check mr-2"></i>Proofread your work before publishing</li>
        </ul>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('image-preview').classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('image-preview').classList.add('hidden');
}

document.getElementById('content').addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = this.scrollHeight + 'px';
});
</script>

<?php
$content = ob_get_clean();
include 'templates/layout.php';
?>