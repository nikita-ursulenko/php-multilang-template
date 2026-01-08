<?php
/**
 * SEO-Optimized Header Template
 * Чистый PHP без JavaScript - все переводы на сервере
 */

// Запускаем сессию для сохранения языка
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Настройки сайта (можно переопределить, создав переменные перед подключением header.php)
$siteName = isset($siteName) ? $siteName : 'PHP Layout Template';
$siteAuthor = isset($siteAuthor) ? $siteAuthor : 'Your Name';
$siteTwitter = isset($siteTwitter) ? $siteTwitter : '';
$siteFacebook = isset($siteFacebook) ? $siteFacebook : '';
$googleVerification = isset($googleVerification) ? $googleVerification : '';
$yandexVerification = isset($yandexVerification) ? $yandexVerification : '';
$bingVerification = isset($bingVerification) ? $bingVerification : '';
$defaultOgImage = isset($defaultOgImage) ? $defaultOgImage : '/images/og-default.jpg';

// Автоматическое определение базового URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
            (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) || 
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') 
            ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
$baseUrl = $protocol . '://' . $host;

// Настройки языков
$languages = [
    'ru' => ['code' => 'ru', 'name' => 'Русский', 'hreflang' => 'ru-RU'],
    'en' => ['code' => 'en', 'name' => 'English', 'hreflang' => 'en-US'],
];

// Маппинг файлов к ключам страниц (если нужно переопределить автоматическое определение)
$pageMapping = isset($pageMapping) ? $pageMapping : [];

// ============================================
// НАСТРОЙКА ROUTE РЕЖИМА
// ============================================
// По умолчанию route режим ВКЛЮЧЕН (true)
// Чтобы выключить для всего сайта, измените значение ниже на false
// 
// ИЗМЕНИТЕ ЭТО ЗНАЧЕНИЕ ДЛЯ ВКЛЮЧЕНИЯ/ВЫКЛЮЧЕНИЯ ROUTE РЕЖИМА:
if (!isset($enableRouteMode)) {
    $enableRouteMode = true; // true = включен, false = выключен
}

// Автоматически включаем route режим, если в URL есть /ru/ или /en/
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$autoRouteMode = preg_match('#^/(ru|en)(/|$)#', parse_url($requestUri, PHP_URL_PATH));

// Приоритет определения route режима:
// 1. Глобальная переменная из router.php (самый высокий приоритет)
// 2. Переменная, установленная перед подключением header.php (если была установлена)
// 3. Автоматическое определение по URL (если в URL есть /ru/ или /en/)
// 4. Значение по умолчанию (false) - установлено выше

// Проверяем приоритеты
if (isset($GLOBALS['enableRouteMode'])) {
    $enableRouteMode = $GLOBALS['enableRouteMode'];
} elseif ($autoRouteMode) {
    $enableRouteMode = true; // Автоматически включаем, если в URL есть язык
}
// Если переменная была установлена перед подключением header.php - она уже имеет нужное значение
// ============================================

// Определяем язык
$currentLang = 'ru'; // По умолчанию

if ($enableRouteMode) {
    // Режим route: проверяем URL на наличие /ru/ или /en/
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $pathParts = explode('/', trim(parse_url($requestUri, PHP_URL_PATH), '/'));
    
    if (!empty($pathParts) && in_array($pathParts[0], ['ru', 'en'])) {
        $currentLang = $pathParts[0];
        $_SESSION['lang'] = $currentLang;
    } elseif (isset($_SESSION['lang']) && in_array($_SESSION['lang'], ['ru', 'en'])) {
        $currentLang = $_SESSION['lang'];
    } else {
        $currentLang = 'ru';
        $_SESSION['lang'] = $currentLang;
    }
} else {
    // Обычный режим: через GET параметр
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['ru', 'en'])) {
        $currentLang = $_GET['lang'];
        $_SESSION['lang'] = $currentLang;
    } elseif (isset($_SESSION['lang']) && in_array($_SESSION['lang'], ['ru', 'en'])) {
        $currentLang = $_SESSION['lang'];
    } else {
        $currentLang = 'ru';
        $_SESSION['lang'] = $currentLang;
    }
}

// Подключаем файлы переводов
$langRu = include __DIR__ . '/../lang/ru.php';
$langEn = include __DIR__ . '/../lang/en.php';

// Выбираем текущий язык
$lang = ($currentLang === 'en') ? $langEn : $langRu;

// Автоматическое определение ключа страницы из имени файла
if (!isset($pageKey)) {
    $currentFile = basename($_SERVER['PHP_SELF']);
    
    // В route режиме может быть /ru/index (без .php), нужно извлечь имя файла
    if ($enableRouteMode) {
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        $path = parse_url($requestUri, PHP_URL_PATH);
        // Убираем /ru/ или /en/ из пути
        $path = preg_replace('#^/(ru|en)(/|$)#', '/', $path);
        if ($path && $path !== '/') {
            $currentFile = basename($path);
            // Убираем расширение .php если есть
            $currentFile = preg_replace('/\.php$/', '', $currentFile);
        }
    }
    
    // Проверяем маппинг
    if (isset($pageMapping[$currentFile])) {
        $pageKey = $pageMapping[$currentFile];
    } else {
        // Автоматически определяем из имени файла (index.php -> index или index -> index)
        $pageKey = pathinfo($currentFile, PATHINFO_FILENAME);
        if (empty($pageKey)) {
            $pageKey = 'index';
        }
    }
}

// Получаем переводы для текущей страницы
$pageData = isset($lang['pages'][$pageKey]) ? $lang['pages'][$pageKey] : $lang['default'];
$pageDataRu = isset($langRu['pages'][$pageKey]) ? $langRu['pages'][$pageKey] : $langRu['default'];
$pageDataEn = isset($langEn['pages'][$pageKey]) ? $langEn['pages'][$pageKey] : $langEn['default'];

// Загружаем переводы текущей страницы напрямую в $t + добавляем common
// Теперь можно использовать $t['h1'] вместо $t['pages']['index']['h1']
$t = array_merge($pageData, ['common' => $lang['common']]);

// Функция для безопасного вывода переводов с поддержкой HTML тегов
function t($key, $allowHtml = false) {
    global $t;
    if (!isset($t[$key])) {
        return '';
    }
    $value = $t[$key];
    if ($allowHtml) {
        // Разрешаем только безопасные теги: code, strong, em, a, br
        // Сначала временно заменяем разрешенные теги на плейсхолдеры
        $placeholders = [];
        $allowedTags = ['code', 'strong', 'em', 'a', 'br'];
        foreach ($allowedTags as $tag) {
            $pattern = '/<' . $tag . '(\s[^>]*)?>|<\/' . $tag . '>/i';
            $value = preg_replace_callback($pattern, function($matches) use (&$placeholders, $tag) {
                $placeholder = '___TAG_' . count($placeholders) . '___';
                $placeholders[$placeholder] = $matches[0];
                return $placeholder;
            }, $value);
        }
        // Экранируем весь текст
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        // Восстанавливаем разрешенные теги
        foreach ($placeholders as $placeholder => $tag) {
            $value = str_replace($placeholder, $tag, $value);
        }
        return $value;
    }
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Функция для автоматического экранирования любого значения
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Функция для автоматического экранирования переводов из $t
function te($key) {
    global $t;
    return e($t[$key] ?? '');
}

// SEO данные (берутся из переводов, которые нужно прописать вручную!)
$title = isset($pageData['title']) ? $pageData['title'] : $lang['default']['title'];
$description = isset($pageData['description']) ? $pageData['description'] : $lang['default']['description'];
$keywords = isset($pageData['keywords']) ? $pageData['keywords'] : $lang['default']['keywords'];

// Для hreflang нужны оба языка
$titleRu = $pageDataRu['title'];
$titleEn = $pageDataEn['title'];
$descRu = $pageDataRu['description'];
$descEn = $pageDataEn['description'];

// Формируем текущий URL
if ($enableRouteMode) {
    // В route режиме URL уже содержит язык
    $currentUrl = $baseUrl . $_SERVER['REQUEST_URI'];
} else {
    $currentUrl = $baseUrl . $_SERVER['REQUEST_URI'];
}

// Определяем изображение для Open Graph (из страницы или дефолтное)
$ogImage = isset($pageData['og_image']) && !empty($pageData['og_image']) 
    ? $baseUrl . $pageData['og_image']
    : $baseUrl . $defaultOgImage;

// Дополнительные SEO данные из страницы
$ogType = isset($pageData['og_type']) ? $pageData['og_type'] : 'website';
$articleAuthor = isset($pageData['article_author']) ? $pageData['article_author'] : $siteAuthor;
$articlePublishedTime = isset($pageData['article_published_time']) ? $pageData['article_published_time'] : '';
$articleModifiedTime = isset($pageData['article_modified_time']) ? $pageData['article_modified_time'] : '';
$articleSection = isset($pageData['article_section']) ? $pageData['article_section'] : '';
$articleTag = isset($pageData['article_tag']) ? $pageData['article_tag'] : '';

// Функция для определения базового пути
function basePath() {
    global $enableRouteMode;
    $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
    $base = $scriptPath === '/' ? '' : $scriptPath;
    
    if ($enableRouteMode) {
        // В route режиме убираем язык из пути если он есть
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        $path = parse_url($requestUri, PHP_URL_PATH);
        if (preg_match('#^/(ru|en)(/|$)#', $path)) {
            $path = preg_replace('#^/(ru|en)(/|$)#', '/', $path);
            $base = dirname($path);
            if ($base === '/' || $base === '.') {
                $base = '';
            }
        }
    }
    
    return $base;
}

// Функция для создания URL с языком
function langUrl($lang) {
    global $enableRouteMode, $baseUrl;
    
    if ($enableRouteMode) {
        // Route режим: /ru/page или /en/page (без .php)
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($requestUri, PHP_URL_PATH);
        $query = parse_url($requestUri, PHP_URL_QUERY);
        
        // Убираем текущий язык из пути (если есть)
        $path = preg_replace('#^/(ru|en)(/|$)#', '/', $path);
        // Убираем начальный слэш если он есть
        $path = ltrim($path, '/');
        
        // Определяем имя файла из текущего запроса
        $currentFile = basename($_SERVER['PHP_SELF']);
        // Убираем расширение .php
        $currentFile = preg_replace('/\.php$/', '', $currentFile);
        
        if (empty($path) || $path === '/') {
            // Если путь пустой, используем текущий файл без .php
            if ($currentFile === 'index') {
                $newPath = '/' . $lang . '/';
            } else {
                $newPath = '/' . $lang . '/' . $currentFile;
            }
        } else {
            // Используем путь из URL (уже без .php)
            $path = preg_replace('/\.php$/', '', $path);
            if ($path === 'index') {
                $newPath = '/' . $lang . '/';
            } else {
                $newPath = '/' . $lang . '/' . $path;
            }
        }
        
        return $baseUrl . $newPath . ($query ? '?' . $query : '');
    } else {
        // Обычный режим: ?lang=ru
        $url = $_SERVER['REQUEST_URI'];
        $url = preg_replace('/[?&]lang=[^&]*/', '', $url);
        $separator = strpos($url, '?') !== false ? '&' : '?';
        return $url . $separator . 'lang=' . $lang;
    }
}

// Функция для создания правильного пути к файлу
function pageUrl($page) {
    global $enableRouteMode, $baseUrl;
    $base = basePath();
    $currentLang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ru';
    
    // Убираем расширение .php из имени страницы
    $pageWithoutExt = preg_replace('/\.php$/', '', $page);
    
    if ($enableRouteMode) {
        // Route режим: /ru/page (без .php)
        if ($pageWithoutExt === 'index') {
            return $baseUrl . '/' . $currentLang . '/';
        } else {
            return $baseUrl . '/' . $currentLang . '/' . $pageWithoutExt;
        }
    } else {
        // Обычный режим: /page.php?lang=ru
        return $base . '/' . $page . '?lang=' . $currentLang;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Primary Meta Tags -->
    <title><?= e($title) ?></title>
    <meta name="title" content="<?= e($title) ?>">
    <meta name="description" content="<?= e($description) ?>">
    <meta name="keywords" content="<?= e($keywords) ?>">
    <meta name="author" content="<?= e($articleAuthor) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="language" content="<?= e($currentLang) ?>">
    <meta name="revisit-after" content="7 days">
    <meta name="rating" content="general">
    <meta name="distribution" content="global">
    <meta name="copyright" content="<?= e($siteName) ?>">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?= e($currentUrl) ?>">
    
    <!-- Alternate Languages (Hreflang) -->
    <link rel="alternate" hreflang="<?= $languages['ru']['hreflang'] ?>" href="<?= e(langUrl('ru')) ?>">
    <link rel="alternate" hreflang="<?= $languages['en']['hreflang'] ?>" href="<?= e(langUrl('en')) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e(langUrl('ru')) ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:url" content="<?= e($currentUrl) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e($title) ?>">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:locale" content="<?= $currentLang === 'ru' ? $languages['ru']['hreflang'] : $languages['en']['hreflang'] ?>">
    <?php if ($currentLang === 'en'): ?>
    <meta property="og:locale:alternate" content="<?= $languages['ru']['hreflang'] ?>">
    <?php else: ?>
    <meta property="og:locale:alternate" content="<?= $languages['en']['hreflang'] ?>">
    <?php endif; ?>
    
    <!-- Article Meta (если страница - статья) -->
    <?php if ($ogType === 'article'): ?>
    <meta property="article:author" content="<?= e($articleAuthor) ?>">
    <?php if (!empty($articlePublishedTime)): ?>
    <meta property="article:published_time" content="<?= e($articlePublishedTime) ?>">
    <?php endif; ?>
    <?php if (!empty($articleModifiedTime)): ?>
    <meta property="article:modified_time" content="<?= e($articleModifiedTime) ?>">
    <?php endif; ?>
    <?php if (!empty($articleSection)): ?>
    <meta property="article:section" content="<?= e($articleSection) ?>">
    <?php endif; ?>
    <?php if (!empty($articleTag)): ?>
    <meta property="article:tag" content="<?= e($articleTag) ?>">
    <?php endif; ?>
    <?php endif; ?>
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?= e($currentUrl) ?>">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:image:alt" content="<?= e($title) ?>">
    <?php if (!empty($siteTwitter)): ?>
    <meta name="twitter:site" content="<?= e($siteTwitter) ?>">
    <meta name="twitter:creator" content="<?= e($siteTwitter) ?>">
    <?php endif; ?>
    
    <!-- Facebook -->
    <?php if (!empty($siteFacebook)): ?>
    <meta property="fb:app_id" content="<?= e($siteFacebook) ?>">
    <?php endif; ?>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= basePath() ?>/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= basePath() ?>/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= basePath() ?>/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= basePath() ?>/favicon-16x16.png">
    <link rel="manifest" href="<?= basePath() ?>/site.webmanifest">
    
    <!-- Theme Color -->
    <meta name="theme-color" content="#2c3e50">
    <meta name="msapplication-TileColor" content="#2c3e50">
    
    <!-- Search Engine Verification -->
    <?php if (!empty($googleVerification)): ?>
    <meta name="google-site-verification" content="<?= e($googleVerification) ?>">
    <?php endif; ?>
    <?php if (!empty($yandexVerification)): ?>
    <meta name="yandex-verification" content="<?= e($yandexVerification) ?>">
    <?php endif; ?>
    <?php if (!empty($bingVerification)): ?>
    <meta name="msvalidate.01" content="<?= e($bingVerification) ?>">
    <?php endif; ?>
    
    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "<?= $ogType === 'article' ? 'Article' : 'WebPage' ?>",
        "name": "<?= e($title) ?>",
        "description": "<?= e($description) ?>",
        "url": "<?= e($currentUrl) ?>",
        "inLanguage": "<?= $currentLang === 'ru' ? 'ru-RU' : 'en-US' ?>",
        "isPartOf": {
            "@type": "WebSite",
            "name": "<?= e($siteName) ?>",
            "url": "<?= e($baseUrl) ?>"
        },
        "image": {
            "@type": "ImageObject",
            "url": "<?= e($ogImage) ?>",
            "width": 1200,
            "height": 630
        }<?php if ($ogType === 'article' && !empty($articleAuthor)): ?>,
        "author": {
            "@type": "Person",
            "name": "<?= e($articleAuthor) ?>"
        }<?php endif; ?><?php if ($ogType === 'article' && !empty($articlePublishedTime)): ?>,
        "datePublished": "<?= e($articlePublishedTime) ?>"<?php endif; ?><?php if ($ogType === 'article' && !empty($articleModifiedTime)): ?>,
        "dateModified": "<?= e($articleModifiedTime) ?>"<?php endif; ?>
    }
    </script>
    
    <!-- Stylesheet -->
    <link rel="stylesheet" href="<?= basePath() ?>/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="container">
                <div class="logo">
                    <a href="<?= pageUrl('index.php') ?>"><?= e($t['common']['site_name']) ?></a>
                </div>
                <ul class="nav-menu">
                    <li><a href="<?= pageUrl('index.php') ?>"><?= e($t['common']['home']) ?></a></li>
                    <li><a href="<?= pageUrl('installation.php') ?>"><?= e($t['common']['installation']) ?></a></li>
                    <li><a href="<?= pageUrl('examples.php') ?>"><?= e($t['common']['examples']) ?></a></li>
                    <li><a href="<?= pageUrl('documentation.php') ?>"><?= e($t['common']['documentation']) ?></a></li>
                    <li><a href="<?= pageUrl('route-faq.php') ?>"><?= e($t['common']['route']) ?></a></li>
                </ul>
                <div class="lang-switcher">
                    <a href="<?= e(langUrl('ru')) ?>" class="<?= $currentLang === 'ru' ? 'active' : '' ?>"><?= e($t['common']['ru']) ?></a>
                    <span>|</span>
                    <a href="<?= e(langUrl('en')) ?>" class="<?= $currentLang === 'en' ? 'active' : '' ?>"><?= e($t['common']['en']) ?></a>
                </div>
            </div>
        </nav>
    </header>
    <main class="container">
