<?php
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../models/EditRequest.php';
require_once __DIR__ . '/../models/Notification.php';

header('Content-Type: application/json');

$auth = new Auth();

if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'You must be logged in']);
    exit();
}

if (!$auth->isWriter()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Only writers can request edit access']);
    exit();
}

$editRequestModel = new EditRequest();
$notificationModel = new Notification();

$user = $auth->getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $input = json_decode(file_get_contents('php://input'), true);

        $articleId = $input['article_id'] ?? null;
        $message = $input['message'] ?? null;

        if (!$articleId) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Article ID is required']);
            exit();
        }

        require_once __DIR__ . '/../models/Article.php';
        $articleModel = new Article();
        $article = $articleModel->find($articleId);

        if (!$article) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Article not found']);
            exit();
        }

        if ($article['author_id'] == $user['id']) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'You cannot request edit access to your own article']);
            exit();
        }

        if ($editRequestModel->hasPendingRequestForArticle($user['id'], $articleId)) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'You already have a pending request for this article']);
            exit();
        }

        $requestId = $editRequestModel->createRequest($articleId, $user['id'], $article['author_id'], $message);
        if ($requestId) {
            $requesterName = $user['first_name'] . ' ' . $user['last_name'];
            $notificationModel->notifyEditRequest($article['author_id'], $requesterName, $article['title'], $requestId);

            echo json_encode(['success' => true, 'message' => 'Edit request sent successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to send edit request']);
        }
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Server error']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>