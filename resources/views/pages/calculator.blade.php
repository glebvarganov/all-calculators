@extends('layouts.app')

@section('title', $calculator['title'] . ' - Калькуляторы')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <!-- Breadcrumb -->
    <div class="mb-8 flex items-center gap-2 text-sm">
        <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Главная</a>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <a href="{{ route('category.show', $calculator['categorySlug']) }}" class="text-gray-600 hover:text-gray-900">{{ $calculator['category'] }}</a>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <span class="text-gray-900 font-medium">{{ $calculator['title'] }}</span>
    </div>

    <!-- Header with Icon -->
    <section class="mb-8 md:mb-12">
        <div class="flex items-start gap-4 md:gap-6">
            <div class="flex h-12 w-12 md:h-14 md:w-14 items-center justify-center rounded-xl bg-blue-600 text-white flex-shrink-0">
                <svg class="h-7 w-7 md:h-8 md:w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">{{ $calculator['title'] }}</h1>
                <p class="text-gray-600">{{ $calculator['description'] }}</p>
            </div>
        </div>
    </section>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12 md:mb-16">
        <!-- Left Column (2/3) -->
        <div class="lg:col-span-2">
            <!-- Calculator -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 md:p-8 mb-8">
                <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-6">Калькулятор</h2>

                <form class="space-y-5" id="percentForm">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Исходное число
                        </label>
                        <input
                            type="number"
                            id="baseNumber"
                            placeholder="Введите число"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Процент
                        </label>
                        <input
                            type="number"
                            id="percentage"
                            placeholder="Введите процент"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Операция
                        </label>
                        <select id="operation" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="percent">Найти процент от числа</option>
                            <option value="increase">Процентное увеличение</option>
                            <option value="decrease">Процентное уменьшение</option>
                        </select>
                    </div>
                </form>

                <!-- Result -->
                <div class="mt-6 p-6 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="text-sm text-gray-600 mb-2">Результат:</p>
                    <p class="text-3xl md:text-4xl font-bold text-blue-600" id="result">0</p>
                </div>
            </div>
        </div>

        <!-- Right Column (1/3) -->
        <div class="lg:col-span-1 space-y-6">
            <!-- How to Use -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Как использовать</h3>
                <ol class="space-y-3">
                    @foreach($calculator['howToUse'] as $index => $step)
                    <li class="flex items-start gap-3">
                        <div class="flex h-6 w-6 items-center justify-center rounded-full bg-blue-50 text-blue-600 text-sm font-semibold flex-shrink-0">
                            {{ $index + 1 }}
                        </div>
                        <span class="text-sm text-gray-600 pt-0.5">{{ $step }}</span>
                    </li>
                    @endforeach
                </ol>
            </div>

            <!-- Similar Calculators -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Похожие калькуляторы</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('category.show', 'finansy') }}" class="text-sm text-blue-600 hover:bg-gray-50 block px-2 py-1 rounded transition-colors">Конвертер валют</a></li>
                    <li><a href="{{ route('category.show', 'finansy') }}" class="text-sm text-blue-600 hover:bg-gray-50 block px-2 py-1 rounded transition-colors">Калькулятор кредита</a></li>
                    <li><a href="{{ route('category.show', 'finansy') }}" class="text-sm text-blue-600 hover:bg-gray-50 block px-2 py-1 rounded transition-colors">Калькулятор депозита</a></li>
                    <li><a href="{{ route('category.show', 'finansy') }}" class="text-sm text-blue-600 hover:bg-gray-50 block px-2 py-1 rounded transition-colors">Калькулятор налогов</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <section class="mb-12 md:mb-16">
        <div class="bg-white rounded-2xl border border-gray-200 p-8 md:p-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">О калькуляторе</h2>
            @foreach($calculator['about'] as $text)
            <p class="text-gray-600 mb-4">{{ $text }}</p>
            @endforeach
        </div>
    </section>

    <!-- FAQ Section -->
    <section>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8">Часто задаваемые вопросы</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($calculator['faq'] as $item)
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">{{ $item['question'] }}</h3>
                <p class="text-gray-600 text-sm">{{ $item['answer'] }}</p>
            </div>
            @endforeach
        </div>
    </section>
</div>

@push('scripts')
<script>
    const baseNumberInput = document.getElementById('baseNumber');
    const percentageInput = document.getElementById('percentage');
    const operationSelect = document.getElementById('operation');
    const resultDisplay = document.getElementById('result');

    function calculate() {
        const baseNum = parseFloat(baseNumberInput.value) || 0;
        const percent = parseFloat(percentageInput.value) || 0;
        const operation = operationSelect.value;

        let result;

        if (operation === 'percent') {
            result = (baseNum * percent) / 100;
        } else if (operation === 'increase') {
            result = baseNum + (baseNum * percent) / 100;
        } else if (operation === 'decrease') {
            result = baseNum - (baseNum * percent) / 100;
        }

        resultDisplay.textContent = result.toLocaleString('ru-RU', {
            maximumFractionDigits: 2,
            minimumFractionDigits: 0
        });
    }

    baseNumberInput.addEventListener('input', calculate);
    percentageInput.addEventListener('input', calculate);
    operationSelect.addEventListener('change', calculate);
</script>
@endpush
@endsection
