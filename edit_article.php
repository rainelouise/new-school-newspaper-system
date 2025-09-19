<?php
require_once 'classes/Auth.php';
require_once 'models/Article.php';
require_once 'models/EditRequest.php';
require_once 'classes/ImageUploader.php';
require_once 'models/Category.php'; // ✅ Add this

$auth = new Auth();
$auth->requireLogin();

$articleModel = new Article();
$editRequestModel = new EditRequest();
$imageUploader = new ImageUploader();
$categoryModel = new Category(); // ✅ Create category model instance
$user = $auth->getCurrentUser();

$articleId = $_GET['id'] ?? null;

if (!$articleId) {
    header('Location: dashboard.php');
    exit();
}

$article = $articleModel->find($articleId);

if (!$article) {
    header('Location: dashboard.php');
    exit();
}

// Check edit access
$canEdit = ($article['author_id'] == $user['id']) 
    || $editRequestModel->hasEditAccess($articleId, $user['id']);

if (!$canEdit) {
    header('Location: article.php?id=' . $articleId);
    exit();
}

$error = '';
$success = '';
$categories = $categoryModel->getAll(); // ✅ Fetch all categories

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $status = $_POST['status'] ?? 'draft';
    $categoryId = $_POST['category_id'] ?? null; // ✅ get category
    $removeImage = isset($_POST['remove_image']);

    if (empty($title) || empty($content)) {
        $error = 'Title and content are required';
    } else {
        $updateData = [
            'title' => $title,
            'content' => $content,
            'excerpt' => $excerpt,
            'status' => $status,
            'category_id' => $categoryId // ✅ Save category
        ];

        // Handle image upload
        if ($removeImage && $article['image_path']) {
            $imageUploader->deleteImage($article['image_path']);
            $updateData['image_path'] = null;
        } elseif (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $imageUploader->uploadImage($_FILES['image']);
            if ($uploadResult['success']) {
                if ($article['image_path']) {
                    $imageUploader->deleteImage($article['image_path']);
                }
                $updateData['image_path'] = $uploadResult['path'];
            } else {
                $error = $uploadResult['message'];
            }
        }

        // Save update
        if (empty($error)) {
            if ($articleModel->update($articleId, $updateData)) {
                $_SESSION['success_message'] = 'Article updated successfully!';
                header('Location: article.php?id=' . $articleId);
                exit();
            } else {
                $error = 'Failed to update article. Please try again.';
            }
        }
    }
}

$pageTitle = "Edit Article";
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-8">
            <div class="text-5xl text-blue-600 mb-4 bounce-animation">
                <i class="fas fa-edit"></i>
            </div>
            <h1 class="text-3xl font-kid text-gray-800 mb-2">Edit Article</h1>
            <p class="text-gray-600">Update your article content</p>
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
                       value="<?php echo htmlspecialchars($article['title']); ?>">
            </div>

            <div>
                <label for="excerpt" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-quote-left mr-2"></i>Article Excerpt (Optional)
                </label>
                <textarea id="excerpt" name="excerpt" rows="3"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                          placeholder="Brief description of your article..."><?php echo htmlspecialchars($article['excerpt']); ?></textarea>
            </div>

            <!-- ✅ Category dropdown -->
            <div>
                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-folder-open mr-2"></i>Category
                </label>
                <select id="category_id" name="category_id"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"
                            <?php echo ($article['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-image mr-2"></i>Article Image (Optional)
                </label>

                <?php if ($article['image_path']): ?>
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Current image:</p>
                        <img src="<?php echo htmlspecialchars($article['image_path']); ?>" alt="Current article image" class="w-32 h-24 object-cover rounded-lg mb-2">
                        <div class="flex items-center">
                            <input type="checkbox" id="remove_image" name="remove_image" value="1" class="mr-2">
                            <label for="remove_image" class="text-sm text-red-600 cursor-pointer">Remove current image</label>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors duration-300">
                    <input type="file" id="image" name="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                    <label for="image" class="cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600 mb-2">Click to upload a new image</p>
                        <p class="text-sm text-gray-500">PNG, JPG, GIF up to 5MB</p>
                    </label>
                    <div id="image-preview" class="hidden mt-4">
                        <img id="preview-img" class="max-w-full h-48 object-cover rounded-lg mx-auto">
                        <button type="button" onclick="removeImagePreview()" class="mt-2 text-red-600 hover:text-red-800">
                            <i class="fas fa-trash mr-1"></i>Remove Selected Image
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
                          placeholder="Write your article content here..."><?php echo htmlspecialchars($article['content']); ?></textarea>
            </div>

            <div>
                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-eye mr-2"></i>Publish Status
                </label>
                <select id="status" name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    <option value="draft" <?php echo $article['status'] === 'draft' ? 'selected' : ''; ?>>Save as Draft</option>
                    <option value="published" <?php echo $article['status'] === 'published' ? 'selected' : ''; ?>>Publish Now</option>
                </select>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold text-lg">
                    <i class="fas fa-save mr-2"></i>Update Article
                </button>
                <a href="article.php?id=<?php echo $articleId; ?>" class="flex-1 bg-gray-600 text-white py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold text-lg text-center">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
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

function removeImagePreview() {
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