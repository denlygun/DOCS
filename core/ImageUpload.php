<?php

namespace core;

class ImageUpload
{
    private $uploadDir = 'images/cars/';
    private $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    private $maxSize = 5 * 1024 * 1024; // 5MB

    public function __construct()
    {
        // Створюємо папку, якщо її немає
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function upload($file)
    {
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return [
                'success' => false,
                'message' => 'Файл не обрано'
            ];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [
                'success' => false,
                'message' => 'Помилка завантаження файлу: ' . $this->getUploadErrorMessage($file['error'])
            ];
        }

        if ($file['size'] > $this->maxSize) {
            return [
                'success' => false,
                'message' => 'Файл занадто великий. Максимальний розмір: ' . ($this->maxSize / 1024 / 1024) . 'MB'
            ];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowedTypes)) {
            return [
                'success' => false,
                'message' => 'Невірний тип файлу. Дозволені: JPG, PNG, GIF, WebP'
            ];
        }

        $extension = $this->getExtensionFromMime($mimeType);
        $filename = 'car_' . uniqid() . '_' . time() . '.' . $extension;
        $targetPath = $this->uploadDir . $filename;

        // Переміщуємо файл
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return [
                'success' => true,
                'filename' => $filename,
                'path' => '/' . $targetPath,
                'full_path' => $targetPath,
                'url' => 'http://' . $_SERVER['HTTP_HOST'] . '/' . $targetPath
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Не вдалося зберегти файл'
            ];
        }
    }

    private function getExtensionFromMime($mimeType)
    {
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];

        return $extensions[$mimeType] ?? 'jpg';
    }

    private function getUploadErrorMessage($errorCode)
    {
        switch ($errorCode) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return 'Файл занадто великий';
            case UPLOAD_ERR_PARTIAL:
                return 'Файл завантажено частково';
            case UPLOAD_ERR_NO_FILE:
                return 'Файл не обрано';
            case UPLOAD_ERR_NO_TMP_DIR:
                return 'Тимчасова папка недоступна';
            case UPLOAD_ERR_CANT_WRITE:
                return 'Не вдалося записати файл';
            case UPLOAD_ERR_EXTENSION:
                return 'Завантаження заблоковано розширенням';
            default:
                return 'Невідома помилка';
        }
    }

    public function delete($filename)
    {
        $filePath = $this->uploadDir . basename($filename);
        if (file_exists($filePath)) {
            return unlink($filePath);
        }
        return false;
    }

    public function getUploadedImages()
    {
        $images = [];
        if (is_dir($this->uploadDir)) {
            $files = array_diff(scandir($this->uploadDir), ['.', '..']);
            foreach ($files as $file) {
                if (is_file($this->uploadDir . $file)) {
                    $images[] = [
                        'filename' => $file,
                        'path' => '/' . $this->uploadDir . $file,
                        'url' => 'http://' . $_SERVER['HTTP_HOST'] . '/' . $this->uploadDir . $file
                    ];
                }
            }
        }
        return $images;
    }
}