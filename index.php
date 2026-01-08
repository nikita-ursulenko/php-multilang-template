<?php
include 'layout/header.php';
?>

<h1><?= te('h1') ?></h1>
<p><?= te('intro') ?></p>

<div class="content-box">
    <h2><?= te('features_title') ?></h2>
    
    <div class="features-grid">
        <div class="feature-card">
            <h3><?= te('feature_1_title') ?></h3>
            <p><?= te('feature_1_desc') ?></p>
        </div>
        <div class="feature-card">
            <h3><?= te('feature_2_title') ?></h3>
            <p><?= te('feature_2_desc') ?></p>
        </div>
        <div class="feature-card">
            <h3><?= te('feature_3_title') ?></h3>
            <p><?= te('feature_3_desc') ?></p>
        </div>
        <div class="feature-card">
            <h3><?= te('feature_4_title') ?></h3>
            <p><?= te('feature_4_desc') ?></p>
        </div>
    </div>
</div>

<div class="content-box">
    <h2>Быстрый старт</h2>
    <p>Установка займет всего несколько минут:</p>
    <ol style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li>Скачайте архив <code>Translate+Route.zip</code></li>
        <li>Распакуйте файлы на сервер</li>
        <li>Откройте <code>index.php</code> в браузере</li>
        <li>Готово! Начните создавать свои страницы</li>
    </ol>
    <div class="info-box" style="margin-top: 1.5rem;">
        <strong>💡 Подробная инструкция по установке доступна на странице <a href="<?= pageUrl('installation.php') ?>">Установка</a>.</strong>
    </div>
    <div class="info-box" style="margin-top: 1rem;">
        <strong>💡 Используйте функции <code>te()</code> для переводов и <code>e()</code> для обычных переменных - они автоматически экранируют текст!</strong>
    </div>
</div>

<div class="content-box">
    <h2>Что включено</h2>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li>✅ <strong>Автоматическое определение страниц</strong> - ключ страницы определяется из имени файла</li>
        <li>✅ <strong>Система переводов</strong> - все переводы в файлах <code>lang/ru.php</code> и <code>lang/en.php</code></li>
        <li>✅ <strong>Автоматическое экранирование</strong> - функции <code>te()</code> и <code>e()</code> для безопасного вывода</li>
        <li>✅ <strong>SEO оптимизация</strong> - автоматическая генерация всех мета-тегов</li>
        <li>✅ <strong>Route режим</strong> - красивые URL вида <code>/ru/page</code> (опционально, настраивается в <code>header.php</code>)</li>
        <li>✅ <strong>Чистый PHP</strong> - без JavaScript, всё работает на сервере</li>
    </ul>
</div>

<div class="content-box" style="text-align: center; padding: 3rem; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
    <h2 style="margin-bottom: 1.5rem;">Готовы начать?</h2>
    <div class="btn-group">
        <a href="download.php" class="btn btn-success btn-lg">
            ⬇ <?= te('download') ?>
        </a>
        <a href="<?= pageUrl('installation.php') ?>" class="btn btn-primary btn-lg">
            <?= te('get_started') ?>
        </a>
        <a href="<?= pageUrl('examples.php') ?>" class="btn btn-secondary btn-lg">
            <?= te('view_examples') ?>
        </a>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
