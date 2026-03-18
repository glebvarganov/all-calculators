@extends('layouts.admin')

@section('title', 'Admin Calculators')
@section('page-title', 'Calculators')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-xl font-semibold text-gray-900">All Calculators</h2>
    <a href="{{ route('admin.calculators.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
        Create Calculator
    </a>
</div>

<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Title</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Category</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Template</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($calculators as $calculator)
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $calculator->title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $calculator->category->title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $calculator->template }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($calculator->published)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Published
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Unpublished
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right text-sm space-x-2">
                        <a href="{{ route('admin.calculators.edit', $calculator) }}" class="text-blue-600 hover:text-blue-700">Edit</a>
                        <form method="POST" action="{{ route('admin.calculators.destroy', $calculator) }}" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-600">No calculators</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $calculators->links() }}
</div>
@endsection
