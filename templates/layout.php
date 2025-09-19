<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>School Newspaper</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'girly-pink': '#ec4899',
                        'soft-pink': '#f9a8d4',
                        'light-pink': '#fce7f3',
                        'pink-rose': '#f43f5e',
                        'pink-purple': '#d946ef',
                        'pink-gray': '#f3f4f6',
                        'warm-gray': '#f9fafb'
                    },
                    fontFamily: {
                        'comic': ['Comic Sans MS', 'cursive'],
                        'kid': ['Fredoka One', 'cursive']
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One:wght@400&display=swap" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #ec4899 0%, #d946ef 100%);
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .bounce-animation {
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-pink-50 to-pink-100 min-h-screen">
    <header class="gradient-bg shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="text-white text-4xl bounce-animation">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-kid text-white">School Times</h1>
                        <p class="text-pink-200 text-sm">Your Daily School News</p>
                    </div>
                </div>

                <nav class="hidden md:flex space-x-6">
                    <a href="index.php" class="text-white hover:text-pink-200 transition-colors duration-300 flex items-center space-x-2">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="text-white hover:text-pink-200 transition-colors duration-300 flex items-center space-x-2">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                        <?php if ($_SESSION['role'] === 'writer'): ?>
                            <a href="create_article.php" class="text-white hover:text-pink-200 transition-colors duration-300 flex items-center space-x-2">
                                <i class="fas fa-plus-circle"></i>
                                <span>Write Article</span>
                            </a>
                            <a href="shared_articles.php" class="text-white hover:text-pink-200 transition-colors duration-300 flex items-center space-x-2">
                                <i class="fas fa-share-alt"></i>
                                <span>Shared Articles</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="admin.php" class="text-white hover:text-pink-200 transition-colors duration-300 flex items-center space-x-2">
                                <i class="fas fa-cog"></i>
                                <span>Admin Panel</span>
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </nav>

                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="relative">
                            <a href="notifications.php" class="text-white hover:text-pink-200 transition-colors duration-300 relative">
                                <i class="fas fa-bell text-xl"></i>
                                <?php
                                require_once 'models/Notification.php';
                                $notificationModel = new Notification();
                                $unreadCount = $notificationModel->getUnreadCount($_SESSION['user_id']);
                                if ($unreadCount > 0):
                                ?>
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center"><?php echo $unreadCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </div>

                        <div class="relative group">
                            <button class="text-white hover:text-pink-200 transition-colors duration-300 flex items-center space-x-2">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span><?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                                <div class="py-2">
                                    <a href="profile.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                        <i class="fas fa-user mr-2"></i>Profile
                                    </a>
                                    <a href="logout.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="bg-white text-pink-600 px-4 py-2 rounded-lg hover:bg-pink-50 transition-colors duration-300 font-semibold">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                        <a href="register.php" class="bg-pink-200 text-pink-800 px-4 py-2 rounded-lg hover:bg-pink-300 transition-colors duration-300 font-semibold">
                            <i class="fas fa-user-plus mr-2"></i>Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <div class="md:hidden bg-white shadow-lg">
        <div class="container mx-auto px-4 py-2">
            <div class="flex justify-between items-center">
                <button id="mobile-menu-btn" class="text-gray-600 hover:text-pink-600 transition-colors duration-300">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div class="text-lg font-kid text-pink-600">School Times</div>
                <div class="w-6"></div>
            </div>
            <div id="mobile-menu" class="hidden mt-4 pb-4">
                <div class="space-y-2">
                    <a href="index.php" class="block py-2 text-gray-600 hover:text-pink-600 transition-colors duration-300">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="block py-2 text-gray-600 hover:text-pink-600 transition-colors duration-300">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>
                        <?php if ($_SESSION['role'] === 'writer'): ?>
                            <a href="create_article.php" class="block py-2 text-gray-600 hover:text-pink-600 transition-colors duration-300">
                                <i class="fas fa-plus-circle mr-2"></i>Write Article
                            </a>
                            <a href="shared_articles.php" class="block py-2 text-gray-600 hover:text-pink-600 transition-colors duration-300">
                                <i class="fas fa-share-alt mr-2"></i>Shared Articles
                            </a>
                        <?php endif; ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="admin.php" class="block py-2 text-gray-600 hover:text-pink-600 transition-colors duration-300">
                                <i class="fas fa-cog mr-2"></i>Admin Panel
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <main class="container mx-auto px-4 py-8">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['info_message'])): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                <?php echo htmlspecialchars($_SESSION['info_message']); unset($_SESSION['info_message']); ?>
            </div>
        <?php endif; ?>

        <?php echo $content; ?>
    </main>

    <footer class="gradient-bg text-white py-8 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-kid mb-4">School Times</h3>
                    <p class="text-pink-200">Bringing you the latest news from our school community. Stay informed, stay connected!</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-pink-200">
                        <li><a href="index.php" class="hover:text-pink-100 transition-colors duration-300">Home</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="dashboard.php" class="hover:text-pink-100 transition-colors duration-300">Dashboard</a></li>
                            <?php if ($_SESSION['role'] === 'writer'): ?>
                                <li><a href="create_article.php" class="hover:text-pink-100 transition-colors duration-300">Write Article</a></li>
                            <?php endif; ?>
                        <?php else: ?>
                            <li><a href="login.php" class="hover:text-pink-100 transition-colors duration-300">Login</a></li>
                            <li><a href="register.php" class="hover:text-pink-100 transition-colors duration-300">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Us</h4>
                    <div class="text-pink-200 space-y-2">
                        <p><i class="fas fa-envelope mr-2"></i>news@schooltimes.edu</p>
                        <p><i class="fas fa-phone mr-2"></i>(0912) 345 6789</p>
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Congressional East Ave, Burol Main, Dasmariñas, Cavite</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-pink-300 mt-8 pt-8 text-center text-pink-200">
                <p>&copy; 2025 School Times. Made with <i class="fas fa-heart text-pink-300"></i> for our school community.</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        setTimeout(function() {
            const alerts = document.querySelectorAll('.bg-green-100, .bg-red-100, .bg-blue-100');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 5000);
    </script>
</body>
</html>