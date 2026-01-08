<?php
include 'layout/header.php';
?>

<h1><?= te('route_title') ?></h1>

<div class="content-box">
    <p><?= te('route_text') ?></p>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('route_info_default', true) ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('route_normal_title') ?></h2>
    <p><?= te('route_normal_text') ?></p>
    <p><strong><?= te('route_examples_label') ?></strong></p>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><code><?= te('route_normal_example_1') ?></code></li>
        <li><code><?= te('route_normal_example_2') ?></code></li>
        <li><code><?= te('route_normal_example_3') ?></code></li>
    </ul>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= te('route_normal_info_1') ?></strong>
    </div>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= te('route_normal_info_2') ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('route_mode_title') ?></h2>
    <p><?= te('route_mode_text') ?></p>
    <p><strong><?= te('route_examples_label') ?></strong></p>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><code><?= te('route_mode_example_1') ?></code></li>
        <li><code><?= te('route_mode_example_2') ?></code></li>
        <li><code><?= te('route_mode_example_3') ?></code></li>
        <li><code><?= te('route_mode_example_4') ?></code></li>
    </ul>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('route_mode_info_1', true) ?></strong>
    </div>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= te('route_mode_info_2') ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('route_config_title') ?></h2>
    <p><?= te('route_config_text') ?></p>
    <pre><code><?= e('// ============================================
// НАСТРОЙКА ROUTE РЕЖИМА
// ============================================
// По умолчанию route режим ВЫКЛЮЧЕН (false)
// Чтобы включить, измените значение ниже на true
// 
// ИЗМЕНИТЕ ЭТО ЗНАЧЕНИЕ ДЛЯ ВКЛЮЧЕНИЯ/ВЫКЛЮЧЕНИЯ ROUTE РЕЖИМА:
if (!isset($enableRouteMode)) {
    $enableRouteMode = false;  // true = включен, false = выключен
}') ?></code></pre>
    <div class="warning-box" style="margin-top: 1rem;">
        <strong><?= t('route_config_warning', true) ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('route_enable_title') ?></h2>
    <p><?= te('route_enable_text') ?></p>
    <pre><code><?= e('<?php
$enableRouteMode = true; // Включаем route режим для этой страницы
include \'layout/header.php\';
?>') ?></code></pre>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= te('route_enable_info') ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('route_server_title') ?></h2>
    <p><?= te('route_server_text') ?></p>
    <pre><code><?= e('php -S localhost:8000 router.php') ?></code></pre>
    <p><?= te('route_server_after') ?></p>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><code><?= te('route_server_example_1') ?></code></li>
        <li><code><?= te('route_server_example_2') ?></code></li>
        <li><code><?= te('route_server_example_3') ?></code></li>
        <li><code><?= te('route_server_example_4') ?></code></li>
    </ul>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('route_server_info', true) ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('route_apache_title') ?></h2>
    <p><?= te('route_apache_text') ?></p>
    <pre><code><?= e('RewriteEngine On
RewriteBase /

# Если запрос не является файлом или директорией
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

# Проверяем наличие языка в пути
RewriteRule ^(ru|en)/(.*)$ $2?lang=$1 [L,QSA]') ?></code></pre>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= te('route_apache_info') ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('route_nginx_title') ?></h2>
    <p><?= te('route_nginx_text') ?></p>
    <pre><code><?= e('location / {
    try_files $uri $uri/ /index.php?$query_string;
    
    # Обработка route режима
    if ($request_uri ~ ^/(ru|en)/(.*)$) {
        set $lang $1;
        set $file $2;
        rewrite ^/(ru|en)/(.*)$ /$2?lang=$1 last;
    }
}') ?></code></pre>
</div>

<div class="content-box">
    <h2><?= te('route_examples_title') ?></h2>
    <h3 style="margin-top: 1rem;"><?= te('route_examples_normal_title') ?></h3>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><code><?= te('route_normal_example_1') ?></code></li>
        <li><code><?= te('route_normal_example_2') ?></code></li>
    </ul>
    <h3 style="margin-top: 1rem;"><?= te('route_examples_route_title') ?></h3>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><code><?= te('route_mode_example_1') ?></code></li>
        <li><code><?= te('route_mode_example_2') ?></code></li>
    </ul>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= te('route_examples_info') ?></strong>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
