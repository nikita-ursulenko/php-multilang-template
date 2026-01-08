# 🚀 Быстрый старт для создания GitHub репозитория

## Название репозитория

**Рекомендуемое:** `php-multilang-template`

## Вариант 1: Через веб-интерфейс GitHub

### Шаг 1: Создайте репозиторий
1. Откройте https://github.com/new
2. **Repository name:** `php-multilang-template`
3. **Description:** `🎓 Учебный PHP шаблон с поддержкой многоязычности и SEO для студентов SycorsMedia`
4. Выберите **Public**
5. **НЕ добавляйте** README, .gitignore, лицензию
6. Нажмите **Create repository**

### Шаг 2: Подключите локальный репозиторий

```bash
cd /Users/semenov/Документы/GitHub/Translate_Route

# Добавьте remote (замените YOUR_USERNAME на ваш GitHub username)
git remote add origin https://github.com/YOUR_USERNAME/php-multilang-template.git

# Отправьте код
git push -u origin main
```

## Вариант 2: Через GitHub CLI

Если у вас установлен `gh`:

```bash
cd /Users/semenov/Документы/GitHub/Translate_Route

# Создать репозиторий
gh repo create php-multilang-template \
  --public \
  --description "🎓 Учебный PHP шаблон с поддержкой многоязычности и SEO для студентов SycorsMedia"

# Отправить код
git push -u origin main
```

## Вариант 3: Использовать готовый скрипт

```bash
cd /Users/semenov/Документы/GitHub/Translate_Route
./create_repo.sh YOUR_GITHUB_USERNAME
```

Затем создайте репозиторий на GitHub и выполните:
```bash
git push -u origin main
```

## После создания репозитория

1. ✅ Добавьте теги (Topics): `php`, `template`, `multilang`, `seo`, `sycorsmedia`
2. ✅ Создайте релиз с архивом `Translate+Route.zip`
3. ✅ Обновите описание репозитория

---

📖 Подробная инструкция: [GITHUB_SETUP.md](GITHUB_SETUP.md)
