<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'All-Calculators')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50">
    <header class="sticky top-0 z-50 w-full border-b border-gray-200 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600">
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <span class="text-lg font-semibold text-gray-900">All-Calculators</span>
                </a>

                <nav class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                        Главная
                    </a>
                    <a href="#" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                        Все калькуляторы
                    </a>
                    <a href="#" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                        Популярные
                    </a>
                </nav>

                <button class="flex items-center gap-2 px-3 py-1.5 text-sm text-gray-600 hover:text-gray-900 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span class="hidden sm:inline">Поиск</span>
                    <kbd class="hidden md:inline-block ml-2 px-2 py-0.5 text-xs bg-gray-100 border border-gray-200 rounded">
                        Ctrl K
                    </kbd>
                </button>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-gray-200 bg-white mt-16 md:mt-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Категории</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="{{ route('category.show', 'finansy') }}" class="hover:text-gray-900">Финансы</a></li>
                        <li><a href="{{ route('category.show', 'tehnicheskie') }}" class="hover:text-gray-900">Технические</a></li>
                        <li><a href="{{ route('category.show', 'ucheba-i-nauka') }}" class="hover:text-gray-900">Учеба и наука</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Популярное</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-gray-900">ИМТ калькулятор</a></li>
                        <li><a href="#" class="hover:text-gray-900">Конвертер валют</a></li>
                        <li><a href="#" class="hover:text-gray-900">Калькулятор %</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Компания</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-gray-900">О нас</a></li>
                        <li><a href="#" class="hover:text-gray-900">Контакты</a></li>
                        <li><a href="#" class="hover:text-gray-900">Политика</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">Помощь</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-gray-900">FAQ</a></li>
                        <li><a href="#" class="hover:text-gray-900">Поддержка</a></li>
                        <li><a href="#" class="hover:text-gray-900">API</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-gray-200">
                <p class="text-sm text-gray-600">
                    © 2026 All-Calculators.ru. Все права защищены.
                </p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
