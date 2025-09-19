<?php
class ImageUploader {
    private $uploadDir = 'uploads/images/';
    private $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private $maxSize = 5 * 1024 * 1024; 

    public function __construct() {
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function uploadImage($file) {
        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'No file uploaded or upload error'];
        }

        if ($file['size'] > $this->maxSize) {
            return ['success' => false, 'message' => 'File too large. Maximum size is 5MB'];
        }

        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $this->allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Allowed types: ' . implode(', ', $this->allowedTypes)];
        }

        $filename = uniqid() . '_' . time() . '.' . $fileExtension;
        $filepath = $this->uploadDir . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'path' => $filepath, 'filename' => $filename];
        } else {
            return ['success' => false, 'message' => 'Failed to move uploaded file'];
        }
    }

    public function deleteImage($imagePath) {
        if (file_exists($imagePath)) {
            return unlink($imagePath);
        }
        return true; 
    }

    public function getImageUrl($imagePath) {
        if ($imagePath && file_exists($imagePath)) {
            return $imagePath;
        }
        return 'assets/images/default-article.jpg'; 
    }
}
?>