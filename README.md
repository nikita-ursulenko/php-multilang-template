# PHP Multilang Template

<div align="center">
  <div style="display:flex; justify-content:center; gap:5px; flex-wrap:wrap; margin: 10px 0;">
    <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"></a>
    <a href="https://developer.mozilla.org/en-US/docs/Web/HTML"><img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5"></a>
    <a href="https://developer.mozilla.org/en-US/docs/Web/CSS"><img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3"></a>
    <a href="https://httpd.apache.org/"><img src="https://img.shields.io/badge/Apache-D22128?style=for-the-badge&logo=apache&logoColor=white" alt="Apache"></a>
    <a href="https://nginx.org/"><img src="https://img.shields.io/badge/Nginx-009639?style=for-the-badge&logo=nginx&logoColor=white" alt="Nginx"></a>
  </div>
</div>

Простой и удобный PHP шаблон для быстрого старта веб-проектов с поддержкой мультиязычности и SEO оптимизацией.

## Описание

PHP Multilang Template — это готовый к использованию шаблон для создания многоязычных веб-сайтов на чистом PHP. Шаблон разработан для студентов и начинающих разработчиков, которые хотят быстро создать сайт с поддержкой нескольких языков без использования сложных фреймворков.

## Основные возможности

### 🌐 Мультиязычность
- Поддержка неограниченного количества языков
- Простая система переводов через файлы `lang/ru.php`, `lang/en.php`
- Автоматическое переключение языков
- Поддержка красивых URL вида `/ru/page` или `/en/page` (Route режим)

### 🔍 SEO оптимизация
- Автоматическая генерация всех SEO мета-тегов
- Open Graph теги для социальных сетей
- Twitter Cards
- Canonical URL
- Hreflang теги для мультиязычности
- JSON-LD структурированные данные (Schema.org)

### 🛡️ Безопасность
- Автоматическое экранирование HTML через функции `te()` и `e()`
- Защита от XSS атак
- Безопасный вывод данных

### ⚡ Простота использования
- Автоматическое определение страниц по имени файла
- Минимальный код для создания новой страницы
- Чистый PHP без зависимостей
- Без JavaScript — всё работает на сервере

### 🎨 Гибкость
- Настраиваемый Route режим для красивых URL
- Поддержка работы с встроенным PHP сервером
- Готовые примеры и документация
- Легко расширяемая структура

## Технические особенности

- **Языки**: PHP 7.4+
- **Зависимости**: Отсутствуют (чистый PHP)
- **Сервер**: Встроенный PHP сервер, Apache, Nginx
- **Архитектура**: Модульная структура с разделением layout и контента

## Структура проекта

```
├── index.php              # Главная страница
├── router.php             # Роутер для встроенного PHP сервера
├── lang/                  # Переводы
│   ├── ru.php            # Русский язык
│   └── en.php            # Английский язык
├── layout/                # Шаблоны
│   ├── header.php        # Шапка сайта с SEO
│   └── footer.php        # Подвал сайта
└── pages/                 # Дополнительные страницы
```

## Функции для работы с переводами

- `te($key)` — вывод и экранирование перевода страницы
- `e($value)` — экранирование любого значения
- `t($key, $allowHtml)` — вывод перевода с поддержкой HTML тегов
- `pageUrl($page)` — генерация URL страницы с учетом языка
- `langUrl($lang)` — генерация URL для переключения языка

## Применение

Шаблон идеально подходит для:
- Корпоративных сайтов
- Портфолио
- Лендингов
- Небольших интернет-магазинов
- Образовательных проектов

## Разработчик

Разработано **nikita-ursulenko** для студентов компании **SycorsMedia**.

---

*Простой, понятный и эффективный инструмент для создания многоязычных веб-сайтов.*
