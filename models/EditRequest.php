<?php
require_once __DIR__ . '/Model.php';

class EditRequest extends Model {
    protected $table = 'edit_requests';

    public function createRequest($articleId, $requesterId, $authorId, $message = null) {
        $data = [
            'article_id' => $articleId,
            'requester_id' => $requesterId,
            'author_id' => $authorId,
            'message' => $message,
            'status' => 'pending'
        ];
        $created = $this->create($data);
        if (!$created) {
            return false;
        }
        return $this->db->lastInsertId();
    }

    public function getPendingRequestsForAuthor($authorId) {
        $query = "SELECT er.*, a.title as article_title, u.first_name, u.last_name, u.username
                  FROM {$this->table} er
                  JOIN articles a ON er.article_id = a.id
                  JOIN users u ON er.requester_id = u.id
                  WHERE er.author_id = :author_id AND er.status = 'pending'
                  ORDER BY er.created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':author_id', $authorId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getRequestsByRequester($requesterId) {
        $query = "SELECT er.*, a.title as article_title, u.first_name, u.last_name, u.username
                  FROM {$this->table} er
                  JOIN articles a ON er.article_id = a.id
                  JOIN users u ON er.author_id = u.id
                  WHERE er.requester_id = :requester_id
                  ORDER BY er.created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':requester_id', $requesterId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPendingRequestsByRequester($requesterId) {
        $query = "SELECT er.*, a.title as article_title, u.first_name, u.last_name, u.username
                  FROM {$this->table} er
                  JOIN articles a ON er.article_id = a.id
                  JOIN users u ON er.author_id = u.id
                  WHERE er.requester_id = :requester_id AND er.status = 'pending'
                  ORDER BY er.created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':requester_id', $requesterId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function hasPendingRequestForArticle($requesterId, $articleId) {
        $query = "SELECT 1 FROM {$this->table}
                  WHERE requester_id = :requester_id AND article_id = :article_id AND status = 'pending' LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':requester_id', $requesterId);
        $stmt->bindParam(':article_id', $articleId);
        $stmt->execute();
        return $stmt->fetchColumn() !== false;
    }

    public function acceptRequest($requestId) {
        $request = $this->find($requestId);
        if ($request) {
            $this->update($requestId, ['status' => 'accepted']);

            $this->grantEditAccess($request['article_id'], $request['requester_id']);

            return true;
        }
        return false;
    }

    public function rejectRequest($requestId) {
        return $this->update($requestId, ['status' => 'rejected']);
    }

    private function grantEditAccess($articleId, $userId) {
        $query = "INSERT INTO shared_articles (article_id, user_id, access_type)
                  VALUES (:article_id, :user_id, 'edit')
                  ON DUPLICATE KEY UPDATE access_type = 'edit'";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':article_id', $articleId);
        $stmt->bindParam(':user_id', $userId);
        return $stmt->execute();
    }

    public function hasEditAccess($articleId, $userId) {
        $query = "SELECT * FROM shared_articles
                  WHERE article_id = :article_id AND user_id = :user_id AND access_type = 'edit'";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':article_id', $articleId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetch() !== false;
    }

    public function getSharedArticlesForUser($userId) {
        $query = "SELECT a.*, u.first_name, u.last_name, u.username, sa.granted_at
                  FROM shared_articles sa
                  JOIN articles a ON sa.article_id = a.id
                  JOIN users u ON a.author_id = u.id
                  WHERE sa.user_id = :user_id AND sa.access_type = 'edit'
                  ORDER BY sa.granted_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>