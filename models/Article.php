<?php
require_once __DIR__ . '/Model.php';

class Article extends Model {
    protected $table = 'articles';

    public function getPublishedArticles($limit = null, $offset = 0) {
        $query = "SELECT a.*, u.first_name, u.last_name, u.username, c.name AS category_name
                  FROM {$this->table} a
                  JOIN users u ON a.author_id = u.id
                  LEFT JOIN categories c ON a.category_id = c.id
                  WHERE a.status = 'published'
                  ORDER BY a.created_at DESC";

        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($query);
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getArticlesByAuthor($authorId, $limit = null, $offset = 0) {
        $query = "SELECT a.*, c.name AS category_name
                  FROM {$this->table} a
                  LEFT JOIN categories c ON a.category_id = c.id
                  WHERE a.author_id = :author_id
                  ORDER BY a.created_at DESC";

        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':author_id', $authorId);
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getArticleWithAuthor($id) {
        $query = "SELECT a.*, u.first_name, u.last_name, u.username, c.name AS category_name
                  FROM {$this->table} a
                  JOIN users u ON a.author_id = u.id
                  LEFT JOIN categories c ON a.category_id = c.id
                  WHERE a.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function publish($id) {
        return $this->update($id, ['status' => 'published']);
    }

    public function unpublish($id) {
        return $this->update($id, ['status' => 'draft']);
    }

    public function getAllArticles($limit = null, $offset = 0) {
        $query = "SELECT a.*, u.first_name, u.last_name, u.username, c.name AS category_name
                  FROM {$this->table} a
                  JOIN users u ON a.author_id = u.id
                  LEFT JOIN categories c ON a.category_id = c.id
                  ORDER BY a.created_at DESC";

        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($query);
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function searchArticles($searchTerm) {
        $query = "SELECT a.*, u.first_name, u.last_name, u.username, c.name AS category_name
                  FROM {$this->table} a
                  JOIN users u ON a.author_id = u.id
                  LEFT JOIN categories c ON a.category_id = c.id
                  WHERE (a.title LIKE :search OR a.content LIKE :search OR a.excerpt LIKE :search OR c.name LIKE :search)
                  AND a.status = 'published'
                  ORDER BY a.created_at DESC";

        $stmt = $this->db->prepare($query);
        $searchTerm = "%{$searchTerm}%";
        $stmt->bindParam(':search', $searchTerm);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>