<?php
require_once 'classes/Auth.php';
require_once 'models/User.php';

$auth = new Auth();

if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        if ($auth->login($username, $password)) {
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid username or password';
        }
    }
}

$pageTitle = "Login";
ob_start();
?>

<div class="max-w-md mx-auto">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-8">
            <div class="text-5xl text-pink-600 mb-4 bounce-animation">
                <i class="fas fa-sign-in-alt"></i>
            </div>
            <h1 class="text-3xl font-kid text-gray-800 mb-2">Welcome Back!</h1>
            <p class="text-gray-600">Sign in to your School Times account</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user mr-2"></i>Username
                </label>
                <input type="text" id="username" name="username" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300"
                       placeholder="Enter your username"
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <input type="password" id="password" name="password" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300"
                       placeholder="Enter your password">
            </div>

            <button type="submit" class="w-full bg-pink-600 text-white py-3 rounded-lg hover:bg-pink-700 transition-colors duration-300 font-semibold text-lg">
                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-gray-600 mb-4">Don't have an account yet?</p>
            <a href="register.php" class="bg-pink-200 text-pink-800 px-6 py-3 rounded-lg hover:bg-pink-300 transition-colors duration-300 font-semibold">
                <i class="fas fa-user-plus mr-2"></i>Create Account
            </a>
        </div>

        <div class="mt-6 text-center">
            <a href="index.php" class="text-pink-600 hover:text-pink-800 transition-colors duration-300">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home
            </a>
        </div>
    </div>

    <div class="mt-8 bg-pink-50 rounded-2xl p-6">
        <h3 class="text-lg font-semibold text-pink-800 mb-4 text-center">
            <i class="fas fa-info-circle mr-2"></i>Demo Accounts
        </h3>
        <div class="space-y-3 text-sm">
            <div class="bg-white rounded-lg p-3">
                <div class="font-semibold text-gray-800">Admin Account:</div>
                <div class="text-gray-600">Username: admin | Password: password</div>
            </div>
            <div class="bg-white rounded-lg p-3">
                <div class="font-semibold text-gray-800">Writer Account:</div>
                <div class="text-gray-600">Username: writer1 | Password: password</div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'templates/layout.php';
?>