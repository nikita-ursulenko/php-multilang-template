<?php
include 'layout/header.php';
?>

<h1><?= te('h1') ?></h1>

<p><?= te('intro') ?></p>

<div class="content-box">
    <h2><?= te('requirements_title') ?></h2>
    <p><?= te('requirements_text') ?></p>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= te('req_1') ?></li>
        <li><?= te('req_2') ?></li>
        <li><?= te('req_3') ?></li>
    </ul>
</div>

<div class="content-box">
    <h2><?= te('step_1_title') ?></h2>
    <p><?= te('step_1_text') ?></p>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('step_1_info', true) ?></strong>
    </div>
    <div style="text-align: center; margin: 1.5rem 0;">
        <a href="download.php" class="btn btn-success" style="text-decoration: none;">
            <?= te('step_1_download') ?>
        </a>
    </div>
    <div class="danger-box" style="margin-top: 1rem;">
        <strong><?= te('step_1_warning') ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('step_2_title') ?></h2>
    <p><?= t('step_2_open', true) ?></p>
    <div class="warning-box" style="margin-top: 1rem;">
        <strong><?= te('step_2_warning') ?></strong>
    </div>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('step_2_server_info', true) ?></strong>
        <pre><code><?= e(te('step_2_server_command')) ?></code></pre>
        <p style="margin: 0.5rem 0 0 0;"><?= t('step_2_server_open', true) ?></p>
    </div>
</div>

<div class="content-box">
    <h2><?= te('step_3_title') ?></h2>
    <p><?= t('step_3_create', true) ?></p>
    <div class="danger-box">
        <strong><?= t('step_3_warning', true) ?></strong>
    </div>
    <pre><code><?= e('<?php
include \'layout/header.php\';
?>

<h1><?= te(\'h1\') ?></h1>
<p><?= te(\'content\') ?></p>

<?php include \'layout/footer.php\'; ?>') ?></code></pre>
</div>

<div class="content-box">
    <h2><?= te('step_4_title') ?></h2>
    <p><?= t('step_4_open', true) ?></p>
    <p><?= te('step_4_explanation') ?></p>
    
    <div class="danger-box" style="margin-top: 1rem;">
        <strong><?= t('step_4_seo_note', true) ?></strong>
    </div>
    
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('step_4_content_note_html', true) ?></strong>
    </div>
    
    <p style="margin-top: 1rem;"><strong><?= t('step_4_example_ru', true) ?></strong></p>
    <pre><code><?= e('\'pages\' => [
    \'services\' => [
        // ОБЯЗАТЕЛЬНО для SEO - пропишите вручную!
        \'title\' => \'Услуги\',
        \'description\' => \'Описание страницы\',
        \'keywords\' => \'услуги, разработка\',
        
        // Контент страницы - пропишите вручную
        \'h1\' => \'Наши услуги\',
        \'content\' => \'Текст страницы...\',
    ],
],') ?></code></pre>
    
    <p style="margin-top: 1rem;"><strong><?= t('step_4_example_en', true) ?></strong></p>
    <pre><code><?= e('\'pages\' => [
    \'services\' => [
        \'title\' => \'Services\',
        \'description\' => \'Page description\',
        \'keywords\' => \'services, development\',
        \'h1\' => \'Our Services\',
        \'content\' => \'Page text...\',
    ],
],') ?></code></pre>
</div>

<div class="content-box">
    <h2><?= te('step_5_title') ?></h2>
    <p><?= te('step_5_text') ?></p>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= te('step_5_success') ?></strong>
        <ul style="list-style-position: inside; margin: 0.5rem 0 0 0; line-height: 1.8;">
            <li><?= te('step_5_success_1') ?></li>
            <li><?= te('step_5_success_2') ?></li>
            <li><?= te('step_5_success_3') ?></li>
        </ul>
    </div>
</div>

<div class="content-box">
    <h2><?= te('functions_title') ?></h2>
    <p><?= te('functions_text') ?></p>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= t('functions_te', true) ?></li>
        <li><?= t('functions_e', true) ?></li>
    </ul>
    <p style="margin-top: 1rem;"><strong><?= te('functions_examples') ?></strong></p>
    <pre><code><?= e('// Вывод перевода страницы
<h1><?= te(\'h1\') ?></h1>
<p><?= te(\'content\') ?></p>

// Вывод обычной переменной
<p>Имя: <?= e($userName) ?></p>

// Вывод вложенных массивов
<a href="#"><?= e($t[\'common\'][\'home\']) ?></a>') ?></code></pre>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= t('functions_info', true) ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('route_mode_title') ?></h2>
    <p><?= t('route_mode_text', true) ?></p>
    <p><?= t('route_mode_change', true) ?></p>
    <pre><code><?= e('$enableRouteMode = false;') ?></code></pre>
    <p><?= te('route_mode_find') ?></p>
    <pre><code><?= e('$enableRouteMode = true;') ?></code></pre>
    <div class="info-box" style="margin-top: 1rem;">
        <strong><?= sprintf(t('route_mode_more', true), pageUrl('route-faq.php')) ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('how_seo_works_title') ?></h2>
    <p><?= te('how_seo_works_text') ?></p>
    <ol style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= t('how_seo_works_list_1', true) ?></li>
        <li><?= t('how_seo_works_list_2', true) ?></li>
        <li><?= t('how_seo_works_list_3', true) ?></li>
        <li><?= t('how_seo_works_list_4', true) ?></li>
    </ol>
    <div class="danger-box" style="margin-top: 1rem;">
        <strong><?= t('how_seo_works_warning', true) ?></strong>
    </div>
</div>

<div class="content-box">
    <h2><?= te('common_errors_title') ?></h2>
    <ul style="list-style-position: inside; margin: 1rem 0; line-height: 1.8;">
        <li><?= te('error_1') ?></li>
        <li><?= te('error_2') ?></li>
        <li><?= t('common_errors_3', true) ?></li>
        <li><?= t('common_errors_4', true) ?></li>
    </ul>
</div>

<div class="content-box" style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724;">
    <p style="margin: 0; font-weight: bold; font-size: 1.1rem;"><?= te('ready') ?></p>
    <p style="margin: 0.5rem 0 0 0;"><?= te('ready_text') ?></p>
</div>

<?php include 'layout/footer.php'; ?>
