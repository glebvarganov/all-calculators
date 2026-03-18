@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-sm font-medium text-gray-600 mb-2">Categories</h3>
        <p class="text-3xl font-bold text-gray-900">{{ $categoriesTotal }}</p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-sm font-medium text-gray-600 mb-2">Total Calculators</h3>
        <p class="text-3xl font-bold text-gray-900">{{ $calculatorsTotal }}</p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-sm font-medium text-gray-600 mb-2">Published</h3>
        <p class="text-3xl font-bold text-green-600">{{ $publishedCalculators }}</p>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-sm font-medium text-gray-600 mb-2">Unpublished</h3>
        <p class="text-3xl font-bold text-red-600">{{ $unpublishedCalculators }}</p>
    </div>
</div>

<!-- Recent Calculators -->
<div class="bg-white rounded-lg border border-gray-200">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Recent Calculators</h2>
    </div>
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Title</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Category</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Template</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentCalculators as $calc)
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $calc->title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $calc->category->title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $calc->template }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($calc->published)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Published
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Unpublished
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-600">No calculators yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
