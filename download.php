<?php
// Скрипт для скачивания архива
$filename = 'Translate+Route.zip';
$filepath = __DIR__ . '/' . $filename;

if (file_exists($filepath)) {
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    header('Cache-Control: no-cache, must-revalidate');
    header('Expires: 0');
    
    readfile($filepath);
    exit;
} else {
    http_response_code(404);
    echo 'File not found';
}
