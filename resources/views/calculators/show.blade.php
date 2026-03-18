@extends('layouts.app')

@section('title', $calculator->title)

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <!-- Breadcrumb -->
    <div class="mb-8 flex items-center gap-2 text-sm">
        <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Главная</a>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <a href="{{ route('category.show', $calculator->category->slug) }}" class="text-gray-600 hover:text-gray-900">{{ $calculator->category->title }}</a>
        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <span class="text-gray-900 font-medium">{{ $calculator->title }}</span>
    </div>

    <!-- Header -->
    <section class="mb-8 md:mb-12">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">{{ $calculator->title }}</h1>
        <p class="text-gray-600 text-base md:text-lg">{{ $calculator->description }}</p>
    </section>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 md:gap-12">
        <!-- Calculator Template -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 md:p-8">
                @include('calculators.templates.' . $calculator->template)
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- How to Use -->
            @if($calculator->content['how_to_use'] ?? null)
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Как использовать</h2>
                <ol class="space-y-2">
                    @foreach($calculator->content['how_to_use'] as $step)
                    <li class="text-sm text-gray-600 flex gap-3">
                        <span class="text-blue-600 font-semibold">{{ $loop->iteration }}.</span>
                        <span>{{ $step }}</span>
                    </li>
                    @endforeach
                </ol>
            </div>
            @endif

            <!-- About -->
            @if($calculator->content['about'] ?? null)
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">О калькуляторе</h2>
                <div class="space-y-3 text-sm text-gray-600">
                    @foreach($calculator->content['about'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- FAQ -->
            @if($calculator->content['faq'] ?? null)
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Вопросы</h2>
                <div class="space-y-3 divide-y divide-gray-200">
                    @foreach($calculator->content['faq'] as $item)
                    <div class="pt-3 first:pt-0">
                        <p class="text-sm font-medium text-gray-900 mb-1">{{ $item['question'] }}</p>
                        <p class="text-xs text-gray-600">{{ $item['answer'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
