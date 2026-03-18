@extends('layouts.app')

@section('title', 'Онлайн Калькуляторы - Бесплатные расчеты')

@section('content')
<!-- Hero Section -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 lg:py-20">
    <div class="max-w-3xl mx-auto text-center">
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4 leading-tight">
            Бесплатные онлайн калькуляторы для любых расчётов
        </h1>
        <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
            Более 130 калькуляторов для финансов, быта, образования и техники. Точные расчеты без регистрации.
        </p>
    </div>
</section>

<!-- Popular Calculators Section -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">Популярные калькуляторы</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
        @foreach($popularCalculators as $calc)
        <a href="{{ route('calculator.show', [$calc->category->slug, $calc->slug]) }}" class="group">
            <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6 hover:shadow-md transition-shadow h-full">
                <div class="flex items-start justify-between mb-3">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900 flex-1 pr-2">{{ $calc->title }}</h3>
                    <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
                <p class="text-sm text-gray-600">{{ $calc->category->title }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>

<!-- Categories Section -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">Все категории</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
        @foreach($categories as $category)
        <a href="{{ route('category.show', $category->slug) }}" class="group">
            <div class="bg-white rounded-2xl border border-gray-200 p-5 md:p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 md:gap-4">
                    <div class="flex h-11 w-11 md:h-12 md:w-12 items-center justify-center rounded-lg {{ $category->color }} text-white flex-shrink-0">
                        @if($category->icon === 'home')
                        <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4m-7 4v8m0-8l-7 4m7-4l7-4"></path>
                        </svg>
                        @elseif($category->icon === 'clock')
                        <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        @elseif($category->icon === 'trending-up')
                        <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        @elseif($category->icon === 'zap')
                        <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        @elseif($category->icon === 'smartphone')
                        <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        @elseif($category->icon === 'graduation-cap')
                        <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17.25m20-11.002c0 5.248-4.5 9.999-10 9.999"></path>
                        </svg>
                        @elseif($category->icon === 'car')
                        <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        @elseif($category->icon === 'hammer')
                        <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        @elseif($category->icon === 'dollar-sign')
                        <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base font-semibold text-gray-900 truncate">{{ $category->title }}</h3>
                        <p class="text-sm text-gray-500">{{ $category->calculators_count ?? 0 }} калькуляторов</p>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</section>

<!-- Stats Section -->
<section class="border-t border-gray-200">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
            <div>
                <div class="text-2xl md:text-3xl font-bold text-gray-900">{{ $totalCalculators }}</div>
                <p class="text-sm text-gray-600 mt-1">Калькуляторов</p>
            </div>
            <div>
                <div class="text-2xl md:text-3xl font-bold text-gray-900">{{ $totalCategories }}</div>
                <p class="text-sm text-gray-600 mt-1">Категорий</p>
            </div>
            <div>
                <div class="text-2xl md:text-3xl font-bold text-gray-900">100%</div>
                <p class="text-sm text-gray-600 mt-1">Бесплатно</p>
            </div>
            <div>
                <div class="text-2xl md:text-3xl font-bold text-gray-900">24/7</div>
                <p class="text-sm text-gray-600 mt-1">Доступно</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 lg:py-20">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8 md:mb-12">Почему выбирают All-Calculators</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
        <div class="flex gap-4 md:gap-5">
            <div class="flex h-12 w-12 md:h-14 md:w-14 items-center justify-center rounded-xl bg-blue-100 text-blue-600 flex-shrink-0">
                <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Точные расчеты</h3>
                <p class="text-gray-600 text-sm">Все формулы проверены и соответствуют международным стандартам</p>
            </div>
        </div>

        <div class="flex gap-4 md:gap-5">
            <div class="flex h-12 w-12 md:h-14 md:w-14 items-center justify-center rounded-xl bg-green-100 text-green-600 flex-shrink-0">
                <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Безопасность данных</h3>
                <p class="text-gray-600 text-sm">Все расчеты происходят локально в браузере, данные не передаются на сервер</p>
            </div>
        </div>

        <div class="flex gap-4 md:gap-5">
            <div class="flex h-12 w-12 md:h-14 md:w-14 items-center justify-center rounded-xl bg-purple-100 text-purple-600 flex-shrink-0">
                <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Быстрые результаты</h3>
                <p class="text-gray-600 text-sm">Получайте результаты мгновенно без ожидания и загрузки страниц</p>
            </div>
        </div>

        <div class="flex gap-4 md:gap-5">
            <div class="flex h-12 w-12 md:h-14 md:w-14 items-center justify-center rounded-xl bg-red-100 text-red-600 flex-shrink-0">
                <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Простота использования</h3>
                <p class="text-gray-600 text-sm">Интуитивный интерфейс, не требует специальных знаний</p>
            </div>
        </div>

        <div class="flex gap-4 md:gap-5">
            <div class="flex h-12 w-12 md:h-14 md:w-14 items-center justify-center rounded-xl bg-yellow-100 text-yellow-600 flex-shrink-0">
                <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Совершенно бесплатно</h3>
                <p class="text-gray-600 text-sm">Без скрытых платежей, подписок или регистрации</p>
            </div>
        </div>

        <div class="flex gap-4 md:gap-5">
            <div class="flex h-12 w-12 md:h-14 md:w-14 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 flex-shrink-0">
                <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 00 14.07 12.5v.5a3.5 3.5 0 107 0v-.5a3.374 3.374 0 00-.552-1.735l-.548.547z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Постоянные обновления</h3>
                <p class="text-gray-600 text-sm">Регулярно добавляем новые калькуляторы и улучшаем функциональность</p>
            </div>
        </div>
    </div>
</section>

<!-- About Service Section -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
    <div class="bg-white rounded-2xl border border-gray-200 p-8 md:p-12">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Что это такое?</h2>
        <p class="text-gray-600 mb-4">
            All-Calculators — это платформа с бесплатными онлайн калькуляторами для различных расчётов. Мы предоставляем инструменты для финансовых операций, научных вычислений, бытовых нужд и многого другого.
        </p>
        <p class="text-gray-600 mb-4">
            Каждый калькулятор разработан профессионалами и протестирован для точности. Мы не собираем персональные данные и не требуем регистрацию.
        </p>
        <p class="text-gray-600">
            Посетите нашу полную библиотеку инструментов и найдите нужный вам калькулятор прямо сейчас.
        </p>
    </div>
</section>

<!-- FAQ Section -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 lg:py-20">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8 text-center">Часто задаваемые вопросы</h2>
    <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="divide-y divide-gray-200">
            <!-- FAQ Item 1 -->
            <div>
                <button class="w-full flex items-center justify-between p-5 md:p-6 hover:bg-gray-50 transition-colors text-left" data-faq-btn>
                    <span class="text-base md:text-lg font-semibold text-gray-900">Бесплатны ли калькуляторы?</span>
                    <svg class="h-5 w-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </button>
                <div class="hidden px-5 md:px-6 pb-5 md:pb-6" data-faq-content>
                    <p class="text-gray-600 text-sm md:text-base">
                        Да, все калькуляторы на нашем сайте полностью бесплатны. Вам не нужно платить, регистрироваться или предоставлять какую-либо информацию.
                    </p>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div>
                <button class="w-full flex items-center justify-between p-5 md:p-6 hover:bg-gray-50 transition-colors text-left" data-faq-btn>
                    <span class="text-base md:text-lg font-semibold text-gray-900">Безопасны ли мои данные?</span>
                    <svg class="h-5 w-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </button>
                <div class="hidden px-5 md:px-6 pb-5 md:pb-6" data-faq-content>
                    <p class="text-gray-600 text-sm md:text-base">
                        Полностью безопасны. Все вычисления происходят локально в вашем браузере. Мы не отправляем ваши данные на сервер и не собираем никаких персональных сведений.
                    </p>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div>
                <button class="w-full flex items-center justify-between p-5 md:p-6 hover:bg-gray-50 transition-colors text-left" data-faq-btn>
                    <span class="text-base md:text-lg font-semibold text-gray-900">Насколько точны расчеты?</span>
                    <svg class="h-5 w-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </button>
                <div class="hidden px-5 md:px-6 pb-5 md:pb-6" data-faq-content>
                    <p class="text-gray-600 text-sm md:text-base">
                        Все калькуляторы используют проверенные математические формулы и соответствуют международным стандартам. Результаты полностью точны.
                    </p>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div>
                <button class="w-full flex items-center justify-between p-5 md:p-6 hover:bg-gray-50 transition-colors text-left" data-faq-btn>
                    <span class="text-base md:text-lg font-semibold text-gray-900">Нужна ли регистрация?</span>
                    <svg class="h-5 w-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </button>
                <div class="hidden px-5 md:px-6 pb-5 md:pb-6" data-faq-content>
                    <p class="text-gray-600 text-sm md:text-base">
                        Нет, регистрация не требуется. Вы можете использовать калькуляторы сразу после открытия сайта.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SEO Text Section -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
    <div class="space-y-4 text-sm md:text-base text-gray-600">
        <p>
            All-Calculators предоставляет наиболее полный набор бесплатных онлайн калькуляторов для повседневных расчётов. Наша миссия — сделать сложные вычисления простыми и доступными для каждого.
        </p>
        <p>
            Независимо от того, нужны ли вам финансовые расчёты, конвертация единиц, вычисление ИМТ или другие операции, мы здесь, чтобы помочь. Все инструменты разработаны профессионалами и регулярно обновляются.
        </p>
        <p>
            Благодаря современному интерфейсу и быстрой работе, вы можете выполнить необходимые расчёты в считанные секунды. Мы постоянно расширяем нашу библиотеку новыми калькуляторами.
        </p>
    </div>
</section>

@push('scripts')
<script>
    document.querySelectorAll('[data-faq-btn]').forEach(btn => {
        btn.addEventListener('click', function() {
            const content = this.nextElementSibling;
            const icon = this.querySelector('svg');

            content.classList.toggle('hidden');
            icon.style.transform = content.classList.contains('hidden') ? 'none' : 'rotate(180deg)';
        });
    });
</script>
@endpush
@endsection
