<?php
/**
 * Router для встроенного PHP сервера
 * Обрабатывает URL вида /ru/page или /en/page (без .php)
 * 
 * Запуск: php -S localhost:8000 router.php
 */

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH);
$query = parse_url($requestUri, PHP_URL_QUERY);

// Специальная обработка для download.php (должен работать всегда)
if (preg_match('#/download\.php$#', $path)) {
    include __DIR__ . '/download.php';
    return true;
}

// Убираем query string для проверки пути
$pathOnly = $path;

// Проверяем, есть ли язык в пути (/ru/ или /en/)
if (preg_match('#^/(ru|en)(/.*)?$#', $pathOnly, $matches)) {
    $lang = $matches[1];
    $filePath = isset($matches[2]) ? trim($matches[2], '/') : '';
    
    // Если путь пустой, это главная страница
    if (empty($filePath) || $filePath === '') {
        $filePath = 'index';
    }
    
    // Убираем расширение .php если есть
    $filePath = preg_replace('/\.php$/', '', $filePath);
    
    // Добавляем .php для поиска файла
    $phpFile = $filePath . '.php';
    
    // Проверяем, существует ли файл в корне
    if (file_exists(__DIR__ . '/' . $phpFile)) {
        // Автоматически включаем route режим через глобальную переменную
        $GLOBALS['enableRouteMode'] = true;
        // Устанавливаем язык в сессию через GET параметр (для совместимости)
        $_GET['lang'] = $lang;
        // Обновляем REQUEST_URI для правильной работы header.php (без .php)
        $_SERVER['REQUEST_URI'] = '/' . $lang . '/' . $filePath;
        // Включаем файл
        include __DIR__ . '/' . $phpFile;
        return true;
    }
    
    // Проверяем, существует ли файл в папке pages
    if (file_exists(__DIR__ . '/pages/' . $phpFile)) {
        // Автоматически включаем route режим через глобальную переменную
        $GLOBALS['enableRouteMode'] = true;
        // Устанавливаем язык в сессию через GET параметр (для совместимости)
        $_GET['lang'] = $lang;
        // Обновляем REQUEST_URI для правильной работы header.php (без .php)
        $_SERVER['REQUEST_URI'] = '/' . $lang . '/' . $filePath;
        // Включаем файл из папки pages
        include __DIR__ . '/pages/' . $phpFile;
        return true;
    }
}

// Если это обычный файл (без языка в пути), проверяем его существование
if ($pathOnly !== '/' && file_exists(__DIR__ . $pathOnly) && !is_dir(__DIR__ . $pathOnly)) {
    return false; // Отдаем файл как есть (статические файлы: CSS, JS, изображения)
}

// Если это корневой путь или директория, проверяем index.php
if ($pathOnly === '/' || is_dir(__DIR__ . $pathOnly)) {
    $indexFile = ($pathOnly === '/') ? 'index.php' : rtrim($pathOnly, '/') . '/index.php';
    if (file_exists(__DIR__ . '/' . $indexFile)) {
        include __DIR__ . '/' . $indexFile;
        return true;
    }
}

// Обработка URL без расширения .php (для обычных страниц без языка в пути)
// Например: /index, /about, /contact
if ($pathOnly !== '/' && !preg_match('#^/(ru|en)(/|$)#', $pathOnly)) {
    $pathWithoutExt = preg_replace('/\.php$/', '', $pathOnly);
    $phpFile = ltrim($pathWithoutExt, '/') . '.php';
    
    // Проверяем в корне
    if (file_exists(__DIR__ . '/' . $phpFile)) {
        include __DIR__ . '/' . $phpFile;
        return true;
    }
    
    // Проверяем в папке pages
    if (file_exists(__DIR__ . '/pages/' . $phpFile)) {
        include __DIR__ . '/pages/' . $phpFile;
        return true;
    }
}

// Если ничего не найдено, возвращаем 404
http_response_code(404);
echo "404 Not Found";
return false;

