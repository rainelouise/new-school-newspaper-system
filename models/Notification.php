<?php
require_once __DIR__ . '/Model.php';

class Notification extends Model {
    protected $table = 'notifications';

    public function createNotification($userId, $type, $title, $message, $relatedId = null) {
        $data = [
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'related_id' => $relatedId,
            'is_read' => false
        ];
        return $this->create($data);
    }

    public function getUserNotifications($userId, $limit = null) {
        $query = "SELECT * FROM {$this->table}
                  WHERE user_id = :user_id
                  ORDER BY created_at DESC";

        if ($limit) {
            $query .= " LIMIT :limit";
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUnreadCount($userId) {
        $query = "SELECT COUNT(*) as count FROM {$this->table}
                  WHERE user_id = :user_id AND is_read = false";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'];
    }

    public function markAsRead($notificationId) {
        return $this->update($notificationId, ['is_read' => true]);
    }

    public function markAllAsRead($userId) {
        $query = "UPDATE {$this->table} SET is_read = true WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        return $stmt->execute();
    }

    public function notifyEditRequest($authorId, $requesterName, $articleTitle, $requestId) {
        $title = "New Edit Request";
        $message = "{$requesterName} has requested edit access to your article: '{$articleTitle}'";
        return $this->createNotification($authorId, 'edit_request', $title, $message, $requestId);
    }

    public function notifyArticleDeleted($authorId, $articleTitle) {
        $title = "Article Deleted";
        $message = "Your article '{$articleTitle}' has been deleted by an administrator.";
        return $this->createNotification($authorId, 'article_deleted', $title, $message);
    }

    public function notifyEditAccepted($requesterId, $articleTitle) {
        $title = "Edit Request Accepted";
        $message = "Your edit request for '{$articleTitle}' has been accepted. You now have edit access.";
        return $this->createNotification($requesterId, 'edit_accepted', $title, $message);
    }

    public function notifyEditRejected($requesterId, $articleTitle) {
        $title = "Edit Request Rejected";
        $message = "Your edit request for '{$articleTitle}' has been rejected.";
        return $this->createNotification($requesterId, 'edit_rejected', $title, $message);
    }

    public function deleteEditRequestNotificationByRelated($userId, $requestId) {
        $query = "DELETE FROM {$this->table} WHERE user_id = :user_id AND type = 'edit_request' AND related_id = :related_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':related_id', $requestId);
        return $stmt->execute();
    }
}
?>