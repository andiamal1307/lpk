<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — LPK Nusantara Skill</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 antialiased">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white text-sm">🎓</div>
                <span class="font-extrabold text-gray-900">LPK <span class="text-indigo-600">Nusantara</span></span>
            </a>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">Halo, <span class="font-semibold text-gray-800">{{ auth()->user()->name }}</span></span>
                <a href="{{ route('home') }}#modul" class="px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">🛒 Beli Modul</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">

        {{-- Flash message --}}
        @if (session('success'))
            <div class="flex items-center gap-3 bg-teal-50 border border-teal-200 text-teal-700 rounded-xl px-4 py-3 mb-6 text-sm">
                ✅ {{ session('success') }}
            </div>
        @endif

        {{-- Welcome --}}
        <div class="bg-indigo-600 rounded-2xl p-8 text-white mb-8">
            <p class="text-indigo-200 text-sm font-medium mb-1">Selamat datang kembali 👋</p>
            <h1 class="text-2xl font-extrabold mb-1">{{ auth()->user()->name }}</h1>
            <p class="text-indigo-100 text-sm max-w-md">Lanjutkan perjalanan belajar Anda dari daftar modul yang sudah dibeli.</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-10">
            <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-2xl flex-shrink-0">📚</div>
                <div>
                    <p class="text-2xl font-extrabold text-gray-900">{{ $cartItems->count() }}</p>
                    <p class="text-sm font-semibold text-gray-700">Modul Dibeli</p>
                </div>
            </div>
            <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-2xl flex-shrink-0">💰</div>
                <div>
                    <p class="text-2xl font-extrabold text-gray-900">
                        Rp {{ number_format($cartItems->sum('price'), 0, ',', '.') }}
                    </p>
                    <p class="text-sm font-semibold text-gray-700">Total Investasi</p>
                </div>
            </div>
            <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-2xl flex-shrink-0">📜</div>
                <div>
                    <p class="text-2xl font-extrabold text-gray-900">0</p>
                    <p class="text-sm font-semibold text-gray-700">Sertifikat</p>
                </div>
            </div>
        </div>

        {{-- Daftar Modul Dibeli --}}
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h2 class="text-base font-bold text-gray-900">🛒 Modul yang Dibeli</h2>
                <a href="{{ route('home') }}#modul" class="text-xs font-semibold text-indigo-600 hover:underline">+ Tambah Modul</a>
            </div>

            @if ($cartItems->isEmpty())
                {{-- Empty state --}}
                <div class="flex flex-col items-center justify-center py-16 text-center px-6">
                    <div class="w-16 h-16 rounded-2xl bg-indigo-50 flex items-center justify-center text-4xl mb-4">🚀</div>
                    <h3 class="text-base font-bold text-gray-900 mb-2">Belum ada modul</h3>
                    <p class="text-sm text-gray-500 max-w-sm mb-6">Kamu belum membeli modul apapun. Jelajahi katalog dan pilih pelatihan yang sesuai tujuan karirmu.</p>
                    <a href="{{ route('home') }}#modul" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">Jelajahi Modul</a>
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($cartItems as $item)
                    @php
                        $tagColors = [
                            'violet' => 'bg-indigo-50 text-indigo-700',
                            'teal'   => 'bg-teal-50 text-teal-700',
                            'pink'   => 'bg-pink-50 text-pink-700',
                            'amber'  => 'bg-amber-50 text-amber-700',
                        ];
                    @endphp
                    <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition-colors">
                        {{-- Icon --}}
                        <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center text-2xl flex-shrink-0">
                            {{ $item->module->icon }}
                        </div>
                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ $tagColors[$item->module->tag] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $item->module->category }}
                                </span>
                            </div>
                            <p class="text-sm font-bold text-gray-900 truncate">{{ $item->module->title }}</p>
                            <p class="text-xs text-gray-400">Dibeli {{ $item->created_at->diffForHumans() }}</p>
                        </div>
                        {{-- Harga --}}
                        <div class="text-right flex-shrink-0">
                            <p class="text-sm font-extrabold text-indigo-600">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        {{-- Hapus --}}
                        <form action="{{ route('cart.remove', $item) }}" method="POST"
                            onsubmit="return confirm('Hapus modul ini dari daftar beli?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors text-sm"
                                title="Hapus">
                                ✕
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>

                {{-- Total --}}
                <div class="flex items-center justify-between px-6 py-4 bg-gray-50 border-t border-gray-100">
                    <p class="text-sm font-semibold text-gray-600">Total ({{ $cartItems->count() }} modul)</p>
                    <p class="text-base font-extrabold text-indigo-600">
                        Rp {{ number_format($cartItems->sum('price'), 0, ',', '.') }}
                    </p>
                </div>
            @endif
        </div>

    </main>

</body>
</html>
