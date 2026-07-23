<aside class="w-60 bg-white border-r border-gray-200 flex flex-col fixed inset-y-0 left-0 z-50">
    {{-- Brand --}}
    <div class="flex items-center gap-2.5 px-5 py-4 border-b border-gray-100">
        <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white text-sm flex-shrink-0">🎓</div>
        <div>
            <p class="text-sm font-extrabold text-gray-900 leading-tight">LPK Nusantara</p>
            <p class="text-xs text-gray-400">Admin Panel</p>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 px-3 py-4 overflow-y-auto">
        <p class="px-2 pt-1 pb-1.5 text-xs font-bold text-gray-400 uppercase tracking-widest">Menu Utama</p>
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium mb-0.5 transition-colors
                {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-base">🏠</span> Dashboard
        </a>

        <p class="px-2 pt-4 pb-1.5 text-xs font-bold text-gray-400 uppercase tracking-widest">Konten</p>
        <a href="{{ route('admin.categories.index') }}"
            class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium mb-0.5 transition-colors
                {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-base">🏷️</span> Kategori
        </a>
        <a href="{{ route('admin.modules.index') }}"
            class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium mb-0.5 transition-colors
                {{ request()->routeIs('admin.modules.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-base">📚</span> Modul Pelatihan
        </a>

        <p class="px-2 pt-4 pb-1.5 text-xs font-bold text-gray-400 uppercase tracking-widest">Manajemen</p>
        <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium text-gray-500 hover:bg-gray-50 hover:text-gray-900 mb-0.5 transition-colors">
            <span class="text-base">👥</span> Pengguna
        </a>
        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }} mb-0.5 transition-colors">
            <span class="text-base">👥</span> Pengguna
        </a>
        <a href="{{ route('admin.registrations.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('admin.registrations.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }} mb-0.5 transition-colors">
            <span class="text-base">📋</span> Pendaftaran
        </a>

        <p class="px-2 pt-4 pb-1.5 text-xs font-bold text-gray-400 uppercase tracking-widest">Laporan</p>
        <a href="{{ route('admin.reports.statistics') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('admin.reports.statistics') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }} mb-0.5 transition-colors">
            <span class="text-base">📊</span> Statistik
        </a>
        <a href="{{ route('admin.reports.financial') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('admin.reports.financial') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }} mb-0.5 transition-colors">
            <span class="text-base">💰</span> Keuangan
        </a>
    </nav>

    {{-- User + Logout --}}
    <div class="px-3 py-4 border-t border-gray-100 space-y-2">
        <div class="flex items-center gap-2.5 px-3 py-2 bg-gray-50 rounded-xl">
            <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400">Administrator</p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-colors">
                🚪 <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
