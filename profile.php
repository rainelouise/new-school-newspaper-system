<?php
require_once 'classes/Auth.php';
require_once 'models/User.php';

$auth = new Auth();
$auth->requireLogin();

$userModel = new User();
$user = $auth->getCurrentUser();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($firstName) || empty($lastName) || empty($email)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        $updateData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email
        ];

        if ($userModel->update($user['id'], $updateData)) {
            $_SESSION['first_name'] = $firstName;
            $_SESSION['last_name'] = $lastName;
            $_SESSION['email'] = $email;
            $_SESSION['success_message'] = 'Profile updated successfully!';
            header('Location: profile.php');
            exit();
        } else {
            $error = 'Failed to update profile. Please try again.';
        }
    }
}

$pageTitle = "Profile";
ob_start();
?>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-8">
            <div class="text-5xl text-purple-600 mb-4 bounce-animation">
                <i class="fas fa-user-circle"></i>
            </div>
            <h1 class="text-3xl font-kid text-gray-800 mb-2">My Profile</h1>
            <p class="text-gray-600">Manage your account information</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-2"></i>First Name
                    </label>
                    <input type="text" id="first_name" name="first_name" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           value="<?php echo htmlspecialchars($user['first_name']); ?>">
                </div>

                <div>
                    <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-2"></i>Last Name
                    </label>
                    <input type="text" id="last_name" name="last_name" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           value="<?php echo htmlspecialchars($user['last_name']); ?>">
                </div>
            </div>

            <div>
                <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-at mr-2"></i>Username
                </label>
                <input type="text" id="username" disabled
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-500"
                       value="<?php echo htmlspecialchars($user['username']); ?>">
                <p class="text-sm text-gray-500 mt-1">Username cannot be changed</p>
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-envelope mr-2"></i>Email
                </label>
                <input type="email" id="email" name="email" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                       value="<?php echo htmlspecialchars($user['email']); ?>">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-shield-alt mr-2"></i>Role
                </label>
                <div class="px-4 py-3 border border-gray-300 rounded-lg bg-gray-100">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'; ?>">
                        <?php echo ucfirst($user['role']); ?>
                    </span>
                </div>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold text-lg">
                    <i class="fas fa-save mr-2"></i>Update Profile
                </button>
                <a href="dashboard.php" class="flex-1 bg-gray-600 text-white py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold text-lg text-center">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                </a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'templates/layout.php';
?>