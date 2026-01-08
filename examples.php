<?php
include 'layout/header.php';
?>

<h1><?= te('h1') ?></h1>

<div class="content-box">
    <h2><?= te('example_1_title') ?></h2>
    <p><?= te('example_1_desc') ?></p>
    <p><strong>Создайте файл <code>about.php</code>:</strong></p>
    <pre><code><?= e('<?php
include \'layout/header.php\';
?>

<h1><?= te(\'h1\') ?></h1>
<p><?= te(\'description\') ?></p>

<?php include \'layout/footer.php\'; ?>') ?></code></pre>
    <p style="margin-top: 1rem;"><strong>Добавьте переводы в <code>lang/ru.php</code> и <code>lang/en.php</code>:</strong></p>
    <pre><code><?= e('\'pages\' => [
    \'about\' => [
        \'title\' => \'О нас\',
        \'description\' => \'Информация о компании\',
        \'keywords\' => \'о нас, компания\',
        \'h1\' => \'О нашей компании\',
        \'description\' => \'Мы занимаемся разработкой...\',
    ],
],') ?></code></pre>
</div>

<div class="content-box">
    <h2><?= te('example_2_title') ?></h2>
    <p><?= te('example_2_desc') ?></p>
    <p><strong>Создайте файл <code>contact.php</code> с формой:</strong></p>
    <pre><code><?= e('<?php
include \'layout/header.php\';
?>

<h1><?= te(\'h1\') ?></h1>

<form method="POST">
    <label><?= te(\'name_label\') ?></label>
    <input type="text" name="name" required>
    
    <label><?= te(\'email_label\') ?></label>
    <input type="email" name="email" required>
    
    <label><?= te(\'message_label\') ?></label>
    <textarea name="message" required></textarea>
    
    <button type="submit"><?= te(\'submit\') ?></button>
</form>

<?php include \'layout/footer.php\'; ?>') ?></code></pre>
    <p style="margin-top: 1rem;"><strong>Добавьте переводы для формы:</strong></p>
    <pre><code><?= e('\'pages\' => [
    \'contact\' => [
        \'title\' => \'Контакты\',
        \'description\' => \'Свяжитесь с нами\',
        \'keywords\' => \'контакты, связь\',
        \'h1\' => \'Свяжитесь с нами\',
        \'name_label\' => \'Ваше имя\',
        \'email_label\' => \'Email\',
        \'message_label\' => \'Сообщение\',
        \'submit\' => \'Отправить\',
    ],
],') ?></code></pre>
</div>

<div class="content-box">
    <h2><?= te('example_3_title') ?></h2>
    <p><?= te('example_3_desc') ?></p>
    <p><strong>Используйте общие переводы из секции <code>common</code>:</strong></p>
    <pre><code><?= e('// В lang/ru.php
\'common\' => [
    \'home\' => \'Главная\',
    \'about\' => \'О нас\',
    \'contact\' => \'Контакты\',
    \'services\' => \'Услуги\',
],

// В шаблоне
<nav>
    <a href="<?= pageUrl(\'index.php\') ?>"><?= e($t[\'common\'][\'home\']) ?></a>
    <a href="<?= pageUrl(\'about.php\') ?>"><?= e($t[\'common\'][\'about\']) ?></a>
    <a href="<?= pageUrl(\'contact.php\') ?>"><?= e($t[\'common\'][\'contact\']) ?></a>
</nav>') ?></code></pre>
    <div class="info-box" style="margin-top: 1rem;">
        <strong>💡 Общие переводы доступны через <code>$t['common']['ключ']</code> на всех страницах. Используйте <code>e($t['common']['ключ'])</code> для экранирования.</strong>
    </div>
</div>

<div class="content-box">
    <h2>Дополнительные примеры</h2>
    
    <h3 style="margin-top: 1rem;">Функции для безопасного вывода</h3>
    <p>Используйте функции <code>te()</code> и <code>e()</code> для автоматического экранирования:</p>
    <pre><code><?= e('// Вывод перевода страницы
<h1><?= te(\'h1\') ?></h1>
<p><?= te(\'description\') ?></p>

// Вывод обычной переменной
<p>Имя: <?= e($userName) ?></p>

// Вывод вложенных массивов (common)
<a href="#"><?= e($t[\'common\'][\'home\']) ?></a>') ?></code></pre>
    
    <h3 style="margin-top: 1rem;">Использование функции pageUrl() для ссылок</h3>
    <p>Функция <code>pageUrl()</code> автоматически генерирует правильные URL с учетом текущего языка и route режима:</p>
    <pre><code><?= e('<a href="<?= pageUrl(\'about.php\') ?>">О нас</a>
<a href="<?= pageUrl(\'contact.php\') ?>">Контакты</a>') ?></code></pre>
    
    <h3 style="margin-top: 1rem;">Использование функции langUrl() для переключения языков</h3>
    <p>Функция <code>langUrl()</code> генерирует URL для переключения языка:</p>
    <pre><code><?= e('<a href="<?= langUrl(\'ru\') ?>">Русский</a>
<a href="<?= langUrl(\'en\') ?>">English</a>') ?></code></pre>
    
    <div class="info-box" style="margin-top: 1rem;">
        <strong>💡 Все функции автоматически учитывают текущий route режим и генерируют правильные URL.</strong>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
