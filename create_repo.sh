#!/bin/bash

# Скрипт для создания GitHub репозитория
# Использование: ./create_repo.sh YOUR_GITHUB_USERNAME

if [ -z "$1" ]; then
    echo "❌ Ошибка: Укажите ваш GitHub username"
    echo "Использование: ./create_repo.sh YOUR_GITHUB_USERNAME"
    exit 1
fi

GITHUB_USER=$1
REPO_NAME="php-multilang-template"

echo "🚀 Создание репозитория $REPO_NAME для $GITHUB_USER..."

# Инициализация git (если еще не инициализирован)
if [ ! -d .git ]; then
    echo "📦 Инициализация git репозитория..."
    git init
fi

# Добавление файлов
echo "📝 Добавление файлов..."
git add .

# Первый коммит
echo "💾 Создание первого коммита..."
git commit -m "Initial commit: PHP Multilang Template for SycorsMedia students"

# Переименование ветки в main
git branch -M main

# Добавление remote
echo "🔗 Подключение к GitHub..."
git remote add origin https://github.com/$GITHUB_USER/$REPO_NAME.git 2>/dev/null || {
    echo "⚠️  Remote уже существует, обновляю..."
    git remote set-url origin https://github.com/$GITHUB_USER/$REPO_NAME.git
}

echo ""
echo "✅ Готово! Теперь выполните следующие шаги:"
echo ""
echo "1. Создайте репозиторий на GitHub:"
echo "   https://github.com/new"
echo "   Название: $REPO_NAME"
echo "   Описание: 🎓 Учебный PHP шаблон с поддержкой многоязычности и SEO для студентов SycorsMedia"
echo ""
echo "2. После создания репозитория выполните:"
echo "   git push -u origin main"
echo ""
echo "Или используйте GitHub CLI (если установлен):"
echo "   gh repo create $REPO_NAME --public --description '🎓 Учебный PHP шаблон с поддержкой многоязычности и SEO для студентов SycorsMedia'"
echo "   git push -u origin main"
