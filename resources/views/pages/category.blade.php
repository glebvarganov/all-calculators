@extends('layouts.app')

@section('title', $category->title . ' - Калькуляторы')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <!-- Breadcrumb -->
    <div class="mb-8 flex items-center gap-2 text-sm">
        <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Главная</a>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <span class="text-gray-900 font-medium">{{ $category->title }}</span>
    </div>

    <!-- Category Header -->
    <section class="mb-12 md:mb-16">
        <div class="flex items-start gap-6 md:gap-8">
            <div class="flex h-14 w-14 md:h-16 md:w-16 items-center justify-center rounded-xl {{ $category->color }} text-white flex-shrink-0">
                @if($category->icon === 'trending-up')
                <svg class="h-8 w-8 md:h-9 md:w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
                @elseif($category->icon === 'home')
                <svg class="h-8 w-8 md:h-9 md:w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4m-7 4v8m0-8l-7 4m7-4l7-4"></path>
                </svg>
                @elseif($category->icon === 'clock')
                <svg class="h-8 w-8 md:h-9 md:w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                @endif
            </div>
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">{{ $category->title }}</h1>
                <p class="text-gray-600 mb-4 text-base md:text-lg">{{ $category->description }}</p>
                <div class="flex items-center gap-3 text-sm">
                    <span class="text-gray-600">
                        @if(isset($subcategories) && $subcategories->count())
                            {{ $subcategories->sum(fn($sub) => $sub->calculators->count()) }} инструментов
                        @else
                            {{ $category->calculators->count() }} инструментов
                        @endif
                    </span>
                    <span class="text-gray-400">•</span>
                    <span class="text-green-600 font-semibold">Бесплатно</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Calculators by Subcategories -->
    @if(isset($subcategories) && $subcategories->count())
        @foreach($subcategories as $subcategory)
        <section class="mb-10 md:mb-14">
            <div class="mb-6">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">{{ $subcategory->title }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                @foreach($subcategory->calculators as $calc)
                <a href="{{ route('calculator.show', [$subcategory->slug, $calc->slug]) }}" class="group">
                    <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6 hover:shadow-md hover:bg-gray-50 transition-all h-full">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <h3 class="text-base md:text-lg font-semibold text-gray-900 flex-1">{{ $calc->title }}</h3>
                            <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm md:text-base text-gray-600">{{ $calc->description }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endforeach
    @else
        <!-- Fallback for categories without subcategories -->
        <section class="mb-12 md:mb-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                @foreach($category->calculators as $calc)
                <a href="{{ route('calculator.show', [$category->slug, $calc->slug]) }}" class="group">
                    <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6 hover:shadow-md hover:bg-gray-50 transition-all h-full">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <h3 class="text-base md:text-lg font-semibold text-gray-900 flex-1">{{ $calc->title }}</h3>
                            <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                        <p class="text-sm md:text-base text-gray-600">{{ $calc->description }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- About Section -->
    @if($category->description)
    <section class="mb-12 md:mb-16">
        <div class="bg-white rounded-2xl border border-gray-200 p-8 md:p-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">О {{ strtolower($category->title) }}</h2>
            <p class="text-gray-600 mb-4">{{ $category->description }}</p>
        </div>
    </section>
    @endif

    <!-- Other Categories Section -->
    @if($others->count())
    <section>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">Другие категории</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
            @foreach($others as $other)
            <a href="{{ route('category.show', $other->slug) }}" class="group">
                <div class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6 hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 md:gap-4">
                        <div class="flex h-11 w-11 md:h-12 md:w-12 items-center justify-center rounded-lg {{ $other->color }} text-white flex-shrink-0">
                            <svg class="h-6 w-6 md:h-7 md:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-gray-900 truncate">{{ $other->title }}</h3>
                            <p class="text-sm text-gray-500">{{ $other->calculators->count() }} калькуляторов</p>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
