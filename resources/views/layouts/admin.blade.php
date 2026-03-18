<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-60 bg-gray-900 text-white flex flex-col">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-800">
                <h1 class="text-xl font-bold">All-Calculators</h1>
            </div>

            <!-- Nav -->
            <nav class="flex-1 p-4 space-y-2">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600' : 'hover:bg-gray-800' }} transition-colors"
                >
                    Dashboard
                </a>
                <a
                    href="{{ route('admin.categories.index') }}"
                    class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600' : 'hover:bg-gray-800' }} transition-colors"
                >
                    Categories
                </a>
                <a
                    href="{{ route('admin.calculators.index') }}"
                    class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.calculators.*') ? 'bg-blue-600' : 'hover:bg-gray-800' }} transition-colors"
                >
                    Calculators
                </a>
            </nav>

            <!-- User -->
            <div class="p-4 border-t border-gray-800">
                <div class="flex items-center justify-between">
                    <span class="text-sm">{{ Auth::user()->email }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top bar -->
            <div class="bg-white border-b border-gray-200 px-8 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-900">@yield('page-title')</h2>
                </div>
            </div>

            <!-- Main -->
            <div class="flex-1 overflow-auto">
                <div class="container mx-auto px-8 py-8">
                    @if ($errors->any())
                        <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                            @foreach ($errors->all() as $error)
                                <p class="text-sm text-red-700">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</body>
</html>
