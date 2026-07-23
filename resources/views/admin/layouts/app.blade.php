<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — LPK Nusantara Skill</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 antialiased">
<div class="flex min-h-screen">

    @include('admin.layouts.sidebar')

    <div class="ml-60 flex-1 flex flex-col min-h-screen">
        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-200 px-7 flex items-center justify-between h-14 sticky top-0 z-40">
            <div>
                <h1 class="text-sm font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs text-gray-400">@yield('page-sub', '')</p>
            </div>
            <div class="flex items-center gap-2">
                @yield('topbar-actions')
                <span class="px-3 py-1 text-xs font-semibold text-indigo-700 bg-indigo-50 rounded-full">Admin</span>
            </div>
        </header>

        {{-- Flash --}}
        @if (session('success'))
        <div class="mx-7 mt-5 flex items-center gap-3 bg-teal-50 border border-teal-200 text-teal-700 rounded-xl px-4 py-3 text-sm">
            ✅ {{ session('success') }}
        </div>
        @endif
        @if (session('error'))
        <div class="mx-7 mt-5 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
            ⚠️ {{ session('error') }}
        </div>
        @endif

        <main class="flex-1 p-7">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
