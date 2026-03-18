# Запуск проекта

## Первый запуск

```bash
# Запустить контейнеры
./vendor/bin/sail up -d

# Установить зависимости (если нужно)
./vendor/bin/sail composer install

# Скомпилировать CSS
./vendor/bin/sail npm run build
```

## Доступные страницы

- **Главная**: http://localhost/
- **Категория**: http://localhost/category/finansy
- **Калькулятор**: http://localhost/category/finansy/calculator

## Структура проекта

```
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php (главный layout)
│   └── pages/
│       ├── home.blade.php (главная страница)
│       ├── category.blade.php (страница категории)
│       └── calculator.blade.php (страница калькулятора)
├── css/
│   ├── app.css (Tailwind CSS)
│   ├── theme.css (кастомные стили)
│   └── fonts.css (шрифты)

app/Http/Controllers/
├── HomeController.php
├── CategoryController.php
└── CalculatorController.php

routes/
└── web.php (маршруты)
```

## Команды

```bash
# Запустить контейнеры
./vendor/bin/sail up

# Остановить контейнеры
./vendor/bin/sail down

# Просмотр логов
./vendor/bin/sail logs -f

# Запуск миграций
./vendor/bin/sail artisan migrate

# Очистка кэша
./vendor/bin/sail artisan cache:clear
```
