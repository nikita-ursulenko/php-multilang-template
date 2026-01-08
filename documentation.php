<?php
include 'layout/header.php';
?>

<h1><?= te('h1') ?></h1>

<div class="content-box">
    <h2><?= te('creating_pages_title') ?></h2>
    <p><?= te('creating_pages_text') ?></p>
    <ol style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= t('creating_steps_1', true) ?></li>
        <li><?= t('creating_steps_2', true) ?></li>
        <li><?= t('creating_steps_3', true) ?></li>
        <li><?= t('creating_steps_4', true) ?></li>
    </ol>
    <div class="warning-box">
        <strong><?= t('creating_warning', true) ?></strong>
    </div>
    <p style="margin-top: 1rem;"><strong><?= te('creating_example') ?></strong></p>
    <pre><code><?= e('<?php
include \'layout/header.php\';
?>

<h1><?= te(\'h1\') ?></h1>
<p><?= te(\'content\') ?></p>

<?php include \'layout/footer.php\'; ?>') ?></code></pre>
</div>

<div class="content-box">
    <h2><?= te('translations_title') ?></h2>
    <p><?= t('translations_text', true) ?></p>
    <div class="danger-box">
        <strong><?= t('translations_warning', true) ?></strong>
    </div>
    
    <h3 style="margin-top: 1.5rem;"><?= te('translations_manual_title') ?></h3>
    <p><?= te('translations_manual_text') ?></p>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= t('translations_manual_1', true) ?></li>
        <li><?= t('translations_manual_2', true) ?></li>
        <li><?= t('translations_manual_3', true) ?></li>
    </ul>
    
    <p style="margin-top: 1rem;"><strong><?= te('translations_example') ?></strong></p>
    <pre><code><?= e('\'pages\' => [
    \'services\' => [
        // Контент страницы (пропишите вручную)
        \'h1\' => \'Наши услуги\',
        \'content\' => \'Текст страницы...\',
        
        // SEO данные (ОБЯЗАТЕЛЬНО пропишите вручную!)
        \'title\' => \'Услуги\',
        \'description\' => \'Описание\',
        \'keywords\' => \'услуги\',
    ],
],') ?></code></pre>
</div>

<div class="content-box">
    <h2><?= te('using_translations_title') ?></h2>
    <p><?= t('using_translations_text', true) ?></p>
    <pre><code><?= e('<h1><?= te(\'h1\') ?></h1>
<p><?= te(\'content\') ?></p>
<span><?= te(\'title\') ?></span>') ?></code></pre>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('using_translations_info', true) ?></strong>
    </div>
    
    <h3 style="margin-top: 1.5rem;"><?= te('functions_available_title') ?></h3>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= t('functions_available_te', true) ?></li>
        <li><?= t('functions_available_e', true) ?></li>
        <li><?= t('functions_available_t', true) ?></li>
    </ul>
    
    <h3 style="margin-top: 1.5rem;"><?= te('functions_difference_title') ?></h3>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= t('functions_difference_te', true) ?></li>
        <li><?= t('functions_difference_e', true) ?></li>
    </ul>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('functions_difference_note', true) ?></strong>
    </div>
    
    <p style="margin-top: 1rem;"><strong><?= te('functions_examples_title') ?></strong></p>
    <pre><code><?= e('// Простой вывод перевода
<h1><?= te(\'h1\') ?></h1>

// Вывод обычной переменной
<p>Пользователь: <?= e($userName) ?></p>

// Вывод вложенного массива
<a href="#"><?= e($t[\'common\'][\'home\']) ?></a>

// Вывод с разрешением HTML тегов
<p><?= t(\'content_with_html\', true) ?></p>') ?></code></pre>
</div>

<div class="content-box">
    <h2><?= te('common_translations_title') ?></h2>
    <p><?= t('common_translations_text', true) ?></p>
    <pre><code><?= e('// В lang/ru.php
\'common\' => [
    \'home\' => \'Главная\',
    \'contact\' => \'Контакты\',
    \'site_name\' => \'Мой сайт\',
],

// В шаблоне - используйте e() для вложенных массивов
<a href="index.php"><?= e($t[\'common\'][\'home\']) ?></a>
<span><?= e($t[\'common\'][\'site_name\']) ?></span>') ?></code></pre>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('common_translations_info', true) ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('new_language_title') ?></h2>
    <p><?= te('new_language_text') ?></p>
    <ol style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= t('new_language_step_1', true) ?></li>
        <li><?= t('new_language_step_2', true) ?></li>
        <li><?= t('new_language_step_3', true) ?></li>
        <li><?= t('new_language_step_4', true) ?></li>
        <li><?= t('new_language_step_5', true) ?></li>
        <li><?= t('new_language_step_6', true) ?></li>
        <li><?= t('new_language_step_7', true) ?></li>
        <li><?= t('new_language_step_8', true) ?></li>
    </ol>
    
    <div class="danger-box" style="margin-top: 1rem;">
        <strong><?= t('new_language_warning', true) ?></strong>
    </div>
    
    <p style="margin-top: 1.5rem;"><strong><?= te('new_language_example_file') ?></strong></p>
    <pre><code><?= e('<?php
return [
    // Общие переводы
    \'common\' => [
        \'site_name\' => \'PHP Layout Template\',
        \'home\' => \'Startseite\',
        \'installation\' => \'Installation\',
        \'examples\' => \'Beispiele\',
        \'documentation\' => \'Dokumentation\',
        \'route\' => \'Route Modus\',
        \'language\' => \'Sprache\',
        \'ru\' => \'Русский\',
        \'en\' => \'English\',
        \'de\' => \'Deutsch\',
        \'copyright\' => \'Alle Rechte vorbehalten\',
    ],
    
    // Страницы
    \'pages\' => [
        \'index\' => [
            \'title\' => \'PHP Layout Template - Startseite\',
            \'description\' => \'Einfaches und praktisches PHP-Template mit Übersetzungsunterstützung und SEO-Optimierung.\',
            \'keywords\' => \'PHP, Template, Layout, Übersetzungen, SEO\',
            \'h1\' => \'Willkommen bei PHP Layout Template\',
            // ... остальные переводы ...
        ],
    ],
    
    // Дефолтные значения
    \'default\' => [
        \'title\' => \'PHP Layout Template\',
        \'description\' => \'Einfaches PHP-Template mit Übersetzungsunterstützung.\',
        \'keywords\' => \'PHP, Layout, Template\',
    ],
];') ?></code></pre>
    
    <p style="margin-top: 1.5rem;"><strong><?= te('new_language_example_header') ?></strong></p>
    <pre><code><?= e('// 1. Добавьте язык в массив $languages (около строки 31)
$languages = [
    \'ru\' => [\'code\' => \'ru\', \'name\' => \'Русский\', \'hreflang\' => \'ru-RU\'],
    \'en\' => [\'code\' => \'en\', \'name\' => \'English\', \'hreflang\' => \'en-US\'],
    \'de\' => [\'code\' => \'de\', \'name\' => \'Deutsch\', \'hreflang\' => \'de-DE\'], // Новый язык
];

// 2. Подключите файл перевода (около строки 100)
$langRu = include __DIR__ . \'/../lang/ru.php\';
$langEn = include __DIR__ . \'/../lang/en.php\';
$langDe = include __DIR__ . \'/../lang/de.php\'; // Новый файл

// 3. Обновите выбор языка (около строки 104)
$lang = ($currentLang === \'en\') ? $langEn : (($currentLang === \'de\') ? $langDe : $langRu);

// 4. Обновите проверки языка (строки 77, 80, 88, 91)
// Замените [\'ru\', \'en\'] на [\'ru\', \'en\', \'de\'] во всех местах

// 5. Обновите регулярные выражения для route режима (строки 52, 115, 228, 251)
// Замените #^/(ru|en)(/|$)# на #^/(ru|en|de)(/|$)#

// 6. Добавьте язык в переключатель (около строки 456)
<div class="lang-switcher">
    <a href="<?= e(langUrl(\'ru\')) ?>" class="<?= $currentLang === \'ru\' ? \'active\' : \'\' ?>"><?= e($t[\'common\'][\'ru\']) ?></a>
    <span>|</span>
    <a href="<?= e(langUrl(\'en\')) ?>" class="<?= $currentLang === \'en\' ? \'active\' : \'\' ?>"><?= e($t[\'common\'][\'en\']) ?></a>
    <span>|</span>
    <a href="<?= e(langUrl(\'de\')) ?>" class="<?= $currentLang === \'de\' ? \'active\' : \'\' ?>"><?= e($t[\'common\'][\'de\']) ?></a>
</div>

// 7. Добавьте hreflang тег в head (около строки 333)
<link rel="alternate" hreflang="<?= $languages[\'de\'][\'hreflang\'] ?>" href="<?= e(langUrl(\'de\')) ?>">') ?></code></pre>
    
    <div class="info-box" style="margin-top: 1rem;">
        <strong>💡 Совет: Используйте поиск по файлу <code>header.php</code> для поиска всех мест, где нужно добавить новый язык. Ищите строки с <code>['ru', 'en']</code> и <code>#^/(ru|en)</code>.</strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('seo_title') ?></h2>
    <p><?= te('seo_text') ?></p>
    
    <h3 style="margin-top: 1.5rem;"><?= te('seo_automatic') ?></h3>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= te('seo_automatic_1') ?></li>
        <li><?= te('seo_automatic_2') ?></li>
        <li><?= te('seo_automatic_3') ?></li>
    </ul>
    
    <h3 style="margin-top: 1.5rem;"><?= te('seo_manual') ?></h3>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= t('seo_manual_1', true) ?></li>
        <li><?= t('seo_manual_2', true) ?></li>
        <li><?= t('seo_manual_3', true) ?></li>
        <li><?= t('seo_manual_4', true) ?></li>
        <li><?= t('seo_manual_5', true) ?></li>
    </ul>
    
    <div class="danger-box" style="margin-top: 1rem;">
        <strong><?= t('seo_warning', true) ?></strong>
    </div>
    
    <p style="margin-top: 1rem;"><strong><?= te('seo_example') ?></strong></p>
    <pre><code><?= e('\'pages\' => [
    \'services\' => [
        // ОБЯЗАТЕЛЬНО пропишите вручную для SEO!
        \'title\' => \'Услуги\',
        \'description\' => \'Описание услуг\',
        \'keywords\' => \'услуги, разработка\',
        
        // Опционально
        \'og_type\' => \'article\',
        \'og_image\' => \'/images/og-services.jpg\',
    ],
],') ?></code></pre>
</div>

<?php include 'layout/footer.php'; ?>
