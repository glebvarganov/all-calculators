@extends('layouts.admin')

@section('title', isset($calculator) ? 'Edit Calculator' : 'Create Calculator')
@section('page-title', isset($calculator) ? 'Edit Calculator' : 'Create Calculator')

@section('content')
<div class="max-w-3xl">
    <form id="calcForm" method="POST" action="{{ isset($calculator) ? route('admin.calculators.update', $calculator) : route('admin.calculators.store') }}">
        @csrf
        @if(isset($calculator))
            @method('PUT')
        @endif

        <!-- Basic Info -->
        <div class="bg-white rounded-lg border border-gray-200 p-6 mb-4">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Basic Info</h2>

            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $calculator->title ?? '') }}"
                    required
                    @change="updateSlug"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                <input
                    type="text"
                    id="slug"
                    name="slug"
                    value="{{ old('slug', $calculator->slug ?? '') }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                @error('slug')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">Select a category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $calculator->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->title }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="template" class="block text-sm font-medium text-gray-700 mb-1">Template *</label>
                <input
                    type="text"
                    id="template"
                    name="template"
                    value="{{ old('template', $calculator->template ?? '') }}"
                    placeholder="e.g. percent, imt, credit"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                @error('template')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >{{ old('description', $calculator->description ?? '') }}</textarea>
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    value="{{ old('sort_order', $calculator->sort_order ?? 0) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
        </div>

        <!-- SEO -->
        <div class="bg-white rounded-lg border border-gray-200 p-6 mb-4">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">SEO</h2>

            <div class="mb-4">
                <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                <input
                    type="text"
                    id="meta_title"
                    name="meta_title"
                    value="{{ old('meta_title', $calculator->meta_title ?? '') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            <div class="mb-4">
                <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                <textarea
                    id="meta_description"
                    name="meta_description"
                    rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >{{ old('meta_description', $calculator->meta_description ?? '') }}</textarea>
            </div>

            <div>
                <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                <input
                    type="text"
                    id="meta_keywords"
                    name="meta_keywords"
                    value="{{ old('meta_keywords', $calculator->meta_keywords ?? '') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
        </div>

        <!-- How to Use -->
        <div class="bg-white rounded-lg border border-gray-200 p-6 mb-4">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Как использовать</h2>
            <div id="howToUseRepeater" class="space-y-2 mb-4">
                @php
                    $howToUse = old('how_to_use', $calculator->content['how_to_use'] ?? []);
                @endphp
                @forelse($howToUse as $item)
                    <div class="flex gap-2">
                        <input type="text" value="{{ $item }}" class="howToUseInput flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                        <button type="button" @click="removeHowToUse($event)" class="text-red-600 hover:text-red-700">×</button>
                    </div>
                @empty
                    <div class="flex gap-2">
                        <input type="text" placeholder="Step 1" class="howToUseInput flex-1 px-4 py-2 border border-gray-300 rounded-lg">
                        <button type="button" @click="removeHowToUse($event)" class="text-red-600 hover:text-red-700">×</button>
                    </div>
                @endforelse
            </div>
            <button type="button" @click="addHowToUse" class="text-blue-600 hover:text-blue-700 text-sm font-medium">+ Добавить шаг</button>
        </div>

        <!-- About -->
        <div class="bg-white rounded-lg border border-gray-200 p-6 mb-4">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">О калькуляторе</h2>
            <div id="aboutRepeater" class="space-y-2 mb-4">
                @php
                    $about = old('about', $calculator->content['about'] ?? []);
                @endphp
                @forelse($about as $item)
                    <div class="flex gap-2">
                        <textarea class="aboutInput flex-1 px-4 py-2 border border-gray-300 rounded-lg" rows="2">{{ $item }}</textarea>
                        <button type="button" @click="removeAbout($event)" class="text-red-600 hover:text-red-700">×</button>
                    </div>
                @empty
                    <div class="flex gap-2">
                        <textarea placeholder="Paragraph 1" class="aboutInput flex-1 px-4 py-2 border border-gray-300 rounded-lg" rows="2"></textarea>
                        <button type="button" @click="removeAbout($event)" class="text-red-600 hover:text-red-700">×</button>
                    </div>
                @endforelse
            </div>
            <button type="button" @click="addAbout" class="text-blue-600 hover:text-blue-700 text-sm font-medium">+ Добавить абзац</button>
        </div>

        <!-- FAQ -->
        <div class="bg-white rounded-lg border border-gray-200 p-6 mb-4">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">FAQ</h2>
            <div id="faqRepeater" class="space-y-3 mb-4">
                @php
                    $faq = old('faq', $calculator->content['faq'] ?? []);
                @endphp
                @forelse($faq as $item)
                    <div class="flex gap-2">
                        <div class="flex-1 space-y-1">
                            <input type="text" value="{{ $item['question'] }}" placeholder="Question" class="faqQuestion w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <textarea placeholder="Answer" class="faqAnswer w-full px-4 py-2 border border-gray-300 rounded-lg" rows="2">{{ $item['answer'] }}</textarea>
                        </div>
                        <button type="button" @click="removeFaq($event)" class="text-red-600 hover:text-red-700">×</button>
                    </div>
                @empty
                    <div class="flex gap-2">
                        <div class="flex-1 space-y-1">
                            <input type="text" placeholder="Question" class="faqQuestion w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <textarea placeholder="Answer" class="faqAnswer w-full px-4 py-2 border border-gray-300 rounded-lg" rows="2"></textarea>
                        </div>
                        <button type="button" @click="removeFaq($event)" class="text-red-600 hover:text-red-700">×</button>
                    </div>
                @endforelse
            </div>
            <button type="button" @click="addFaq" class="text-blue-600 hover:text-blue-700 text-sm font-medium">+ Добавить вопрос</button>
        </div>

        <!-- Published -->
        <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
            <label class="flex items-center">
                <input
                    type="checkbox"
                    name="published"
                    value="1"
                    {{ old('published', $calculator->published ?? true) ? 'checked' : '' }}
                    class="w-4 h-4 text-blue-600 border-gray-300 rounded"
                >
                <span class="ml-2 text-sm font-medium text-gray-700">Published</span>
            </label>
        </div>

        <!-- Hidden content JSON -->
        <input type="hidden" id="contentJson" name="content" value="">

        <!-- Buttons -->
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                {{ isset($calculator) ? 'Update' : 'Create' }}
            </button>
            <a href="{{ route('admin.calculators.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-900 px-6 py-2 rounded-lg transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    function updateSlug() {
        const title = document.getElementById('title').value;
        const slug = title
            .toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        document.getElementById('slug').value = slug;
    }

    function addHowToUse() {
        const repeater = document.getElementById('howToUseRepeater');
        const div = document.createElement('div');
        div.className = 'flex gap-2';
        div.innerHTML = `
            <input type="text" class="howToUseInput flex-1 px-4 py-2 border border-gray-300 rounded-lg">
            <button type="button" onclick="removeHowToUse(event)" class="text-red-600 hover:text-red-700">×</button>
        `;
        repeater.appendChild(div);
    }

    function removeHowToUse(e) {
        e.preventDefault();
        e.target.closest('.flex').remove();
    }

    function addAbout() {
        const repeater = document.getElementById('aboutRepeater');
        const div = document.createElement('div');
        div.className = 'flex gap-2';
        div.innerHTML = `
            <textarea class="aboutInput flex-1 px-4 py-2 border border-gray-300 rounded-lg" rows="2"></textarea>
            <button type="button" onclick="removeAbout(event)" class="text-red-600 hover:text-red-700">×</button>
        `;
        repeater.appendChild(div);
    }

    function removeAbout(e) {
        e.preventDefault();
        e.target.closest('.flex').remove();
    }

    function addFaq() {
        const repeater = document.getElementById('faqRepeater');
        const div = document.createElement('div');
        div.className = 'flex gap-2';
        div.innerHTML = `
            <div class="flex-1 space-y-1">
                <input type="text" placeholder="Question" class="faqQuestion w-full px-4 py-2 border border-gray-300 rounded-lg">
                <textarea placeholder="Answer" class="faqAnswer w-full px-4 py-2 border border-gray-300 rounded-lg" rows="2"></textarea>
            </div>
            <button type="button" onclick="removeFaq(event)" class="text-red-600 hover:text-red-700">×</button>
        `;
        repeater.appendChild(div);
    }

    function removeFaq(e) {
        e.preventDefault();
        e.target.closest('.flex').remove();
    }

    document.getElementById('calcForm').addEventListener('submit', function(e) {
        const howToUse = Array.from(document.querySelectorAll('.howToUseInput')).map(el => el.value).filter(v => v);
        const about = Array.from(document.querySelectorAll('.aboutInput')).map(el => el.value).filter(v => v);
        const faq = Array.from(document.querySelectorAll('input.faqQuestion')).map((el, idx) => {
            const answer = document.querySelectorAll('textarea.faqAnswer')[idx]?.value || '';
            return { question: el.value, answer };
        }).filter(item => item.question);

        const content = {
            how_to_use: howToUse,
            about,
            faq,
        };

        document.getElementById('contentJson').value = JSON.stringify(content);
    });
</script>
@endsection
