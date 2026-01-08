# Инструкция по созданию GitHub репозитория

## Название репозитория

Рекомендуемое название: **`php-multilang-template`**

Альтернативные варианты:
- `sycorsmedia-php-multilang-template`
- `php-multilang-starter`
- `simple-php-multilang-template`

## Шаги для создания репозитория

### 1. Создайте репозиторий на GitHub

1. Перейдите на https://github.com/new
2. **Repository name:** `php-multilang-template`
3. **Description:** `🎓 Учебный PHP шаблон с поддержкой многоязычности и SEO для студентов SycorsMedia`
4. Выберите **Public** или **Private**
5. **НЕ** добавляйте README, .gitignore или лицензию (они уже есть)
6. Нажмите **Create repository**

### 2. Подключите локальный репозиторий к GitHub

Выполните команды в терминале (замените `USERNAME` на ваш GitHub username):

```bash
cd /Users/semenov/Документы/GitHub/Translate_Route

# Добавьте все файлы
git add .

# Сделайте первый коммит
git commit -m "Initial commit: PHP Multilang Template for SycorsMedia students"

# Добавьте remote (замените USERNAME)
git remote add origin https://github.com/USERNAME/php-multilang-template.git

# Или если используете SSH:
# git remote add origin git@github.com:USERNAME/php-multilang-template.git

# Переименуйте ветку в main (если нужно)
git branch -M main

# Отправьте код на GitHub
git push -u origin main
```

### 3. Настройки репозитория (опционально)

После создания репозитория на GitHub:

1. Перейдите в **Settings** → **Pages**
2. Выберите источник: **GitHub Actions** (если планируете деплой)
3. Или оставьте как есть для простого клонирования

### 4. Добавьте темы (Topics) на GitHub

В настройках репозитория добавьте теги:
- `php`
- `template`
- `multilang`
- `multilingual`
- `seo`
- `starter-template`
- `sycorsmedia`
- `education`
- `students`

### 5. Добавьте описание

В описании репозитория укажите:
```
🎓 Учебный PHP шаблон с поддержкой многоязычности и SEO для студентов SycorsMedia. Простой, понятный, без зависимостей.
```

## Быстрая команда для создания репозитория

Если у вас установлен GitHub CLI (`gh`):

```bash
cd /Users/semenov/Документы/GitHub/Translate_Route

# Создать репозиторий
gh repo create php-multilang-template --public --description "🎓 Учебный PHP шаблон с поддержкой многоязычности и SEO для студентов SycorsMedia"

# Добавить файлы и отправить
git add .
git commit -m "Initial commit: PHP Multilang Template for SycorsMedia students"
git push -u origin main
```

## После создания репозитория

1. ✅ Обновите ссылки в README.md (если нужно)
2. ✅ Добавьте скриншоты в папку `screenshots/` (уже есть)
3. ✅ Проверьте, что все работает после клонирования
4. ✅ Создайте релиз (Release) с архивом `Translate+Route.zip`

## Создание релиза

1. Перейдите в **Releases** → **Create a new release**
2. **Tag version:** `v1.0.0`
3. **Release title:** `v1.0.0 - Initial Release`
4. **Description:** 
   ```
   Первый релиз PHP Multilang Template для студентов SycorsMedia.
   
   ✨ Основные возможности:
   - Поддержка многоязычности (RU/EN)
   - SEO оптимизация
   - Route режим для красивых URL
   - Простая система переводов
   ```
5. Загрузите файл `Translate+Route.zip` в **Attach binaries**
6. Нажмите **Publish release**
