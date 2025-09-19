<?php
require_once 'classes/Auth.php';
require_once 'models/Notification.php';
require_once 'models/EditRequest.php';

$auth = new Auth();
$auth->requireLogin();

$notificationModel = new Notification();
$editRequestModel = new EditRequest();
$user = $auth->getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $notificationId = $_POST['notification_id'] ?? null;
    $requestId = $_POST['request_id'] ?? null;

    if ($action === 'mark_read' && $notificationId) {
        $notificationModel->markAsRead($notificationId);
        $_SESSION['success_message'] = 'Notification marked as read';
    } elseif ($action === 'mark_all_read') {
        $notificationModel->markAllAsRead($user['id']);
        $_SESSION['success_message'] = 'All notifications marked as read';
    } elseif ($action === 'accept_request' && $requestId) {
        if ($editRequestModel->acceptRequest($requestId)) {
            if ($notificationId) { $notificationModel->delete($notificationId); }
            $notificationModel->deleteEditRequestNotificationByRelated($user['id'], $requestId);
            $_SESSION['success_message'] = 'Edit request accepted';
        } else {
            $_SESSION['error_message'] = 'Failed to accept edit request';
        }
    } elseif ($action === 'reject_request' && $requestId) {
        if ($editRequestModel->rejectRequest($requestId)) {
            if ($notificationId) { $notificationModel->delete($notificationId); }
            $notificationModel->deleteEditRequestNotificationByRelated($user['id'], $requestId);
            $_SESSION['success_message'] = 'Edit request rejected';
        } else {
            $_SESSION['error_message'] = 'Failed to reject edit request';
        }
    }

    $redirect = $_POST['redirect'] ?? '';
    if ($redirect) {
        header('Location: ' . $redirect);
    } else {
        header('Location: notifications.php');
    }
    exit();
}

$notifications = $notificationModel->getUserNotifications($user['id']);
$unreadCount = $notificationModel->getUnreadCount($user['id']);

$pageTitle = "Notifications";
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <div class="gradient-bg text-white py-8 rounded-2xl mb-8">
        <div class="text-center">
            <div class="text-4xl mb-4 bounce-animation">
                <i class="fas fa-bell"></i>
            </div>
            <h1 class="text-3xl font-kid mb-2">Notifications</h1>
            <p class="text-blue-200">Stay updated with your School Times activity</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <span class="text-lg font-semibold text-gray-700">
                    <?php echo count($notifications); ?> Total Notifications
                </span>
                <?php if ($unreadCount > 0): ?>
                    <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <?php echo $unreadCount; ?> Unread
                    </span>
                <?php endif; ?>
            </div>

            <?php if ($unreadCount > 0): ?>
                <form method="POST" class="inline">
                    <input type="hidden" name="action" value="mark_all_read">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                        <i class="fas fa-check-double mr-2"></i>Mark All as Read
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($notifications)): ?>
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <div class="text-6xl text-gray-300 mb-6">
                <i class="fas fa-bell-slash"></i>
            </div>
            <h2 class="text-2xl font-semibold text-gray-600 mb-4">No Notifications</h2>
            <p class="text-gray-500 mb-8">You're all caught up! No new notifications at the moment.</p>
            <a href="dashboard.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($notifications as $notification): ?>
                <div class="bg-white rounded-2xl shadow-lg p-6 <?php echo !$notification['is_read'] ? 'border-l-4 border-blue-500' : ''; ?>">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <?php
                                $iconClass = '';
                                $iconColor = '';
                                switch ($notification['type']) {
                                    case 'edit_request':
                                        $iconClass = 'fas fa-hand-paper';
                                        $iconColor = 'text-blue-500';
                                        break;
                                    case 'article_deleted':
                                        $iconClass = 'fas fa-trash';
                                        $iconColor = 'text-red-500';
                                        break;
                                    case 'edit_accepted':
                                        $iconClass = 'fas fa-check-circle';
                                        $iconColor = 'text-green-500';
                                        break;
                                    case 'edit_rejected':
                                        $iconClass = 'fas fa-times-circle';
                                        $iconColor = 'text-red-500';
                                        break;
                                    default:
                                        $iconClass = 'fas fa-bell';
                                        $iconColor = 'text-gray-500';
                                }
                                ?>
                                <i class="<?php echo $iconClass . ' ' . $iconColor; ?> mr-3"></i>
                                <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($notification['title']); ?></h3>
                                <?php if (!$notification['is_read']): ?>
                                    <span class="ml-2 bg-blue-500 text-white text-xs px-2 py-1 rounded-full">New</span>
                                <?php endif; ?>
                            </div>

                            <p class="text-gray-600 mb-3"><?php echo htmlspecialchars($notification['message']); ?></p>

                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-clock mr-2"></i>
                                <span><?php echo date('M j, Y g:i A', strtotime($notification['created_at'])); ?></span>
                            </div>
                        </div>

                        <div class="flex items-center space-x-2 ml-4">
                            <?php if (!$notification['is_read']): ?>
                                <form method="POST" class="inline">
                                    <input type="hidden" name="action" value="mark_read">
                                    <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                    <button type="submit" class="text-blue-600 hover:text-blue-800 transition-colors duration-300" title="Mark as read">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if ($notification['type'] === 'edit_request' && $notification['related_id']): ?>
                                <div class="flex space-x-2">
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="action" value="accept_request">
                                        <input type="hidden" name="request_id" value="<?php echo $notification['related_id']; ?>">
                                        <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                        <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 transition-colors duration-300 text-sm font-semibold">
                                            <i class="fas fa-check mr-1"></i>Accept
                                        </button>
                                    </form>
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="action" value="reject_request">
                                        <input type="hidden" name="request_id" value="<?php echo $notification['related_id']; ?>">
                                        <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 transition-colors duration-300 text-sm font-semibold">
                                            <i class="fas fa-times mr-1"></i>Reject
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-8">
            <a href="dashboard.php" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors duration-300 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include 'templates/layout.php';
?>