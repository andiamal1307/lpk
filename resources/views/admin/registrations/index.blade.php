@extends('admin.layouts.app')

@section('title', 'Data Pendaftaran')
@section('page-title', 'Data Pendaftaran')
@section('page-sub', 'Monitor dan analisis pendaftaran pengguna')

@section('content')

{{-- Statistics --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl">📊</div>
        <div>
            <p class="text-2xl font-extrabold text-gray-900">{{ $stats['total_registrations'] }}</p>
            <p class="text-sm font-semibold text-gray-600">Total Pendaftaran</p>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl">📅</div>
        <div>
            <p class="text-2xl font-extrabold text-gray-900">{{ $stats['today_registrations'] }}</p>
            <p class="text-sm font-semibold text-gray-600">Hari Ini</p>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-2xl">📈</div>
        <div>
            <p class="text-2xl font-extrabold text-gray-900">{{ $stats['this_week'] }}</p>
            <p class="text-sm font-semibold text-gray-600">Minggu Ini</p>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center text-2xl">🗓️</div>
        <div>
            <p class="text-2xl font-extrabold text-gray-900">{{ $stats['this_month'] }}</p>
            <p class="text-sm font-semibold text-gray-600">Bulan Ini</p>
        </div>
    </div>
</div>

{{-- Registration Trend Chart --}}
<div class="bg-white border border-gray-200 rounded-2xl p-6 mb-8">
    <h3 class="text-lg font-bold text-gray-900 mb-4">Trend Pendaftaran (7 Hari Terakhir)</h3>
    <div class="h-64 flex items-end justify-between gap-2">
        @foreach($registrationTrend as $day)
        <div class="flex flex-col items-center flex-1">
            <div class="w-full bg-indigo-100 rounded-t-lg flex items-end justify-center relative" style="height: {{ $day['count'] > 0 ? max(20, ($day['count'] / max(array_column($registrationTrend, 'count'))) * 200) : 20 }}px">
                <span class="text-xs font-bold text-indigo-600 mb-2">{{ $day['count'] }}</span>
                <div class="absolute bottom-0 w-full bg-indigo-500 rounded-t-lg" style="height: {{ $day['count'] > 0 ? max(4, ($day['count'] / max(array_column($registrationTrend, 'count'))) * 200) : 4 }}px"></div>
            </div>
            <p class="text-xs font-medium text-gray-600 mt-2">{{ $day['date'] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- Filter and Search --}}
<div class="bg-white border border-gray-200 rounded-2xl p-5 mb-5">
    <form method="GET" class="flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-64">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Cari nama atau email pengguna..." 
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none text-sm">
        </div>
        <div>
            <input type="date" name="date_from" value="{{ request('date_from') }}" 
                class="px-4 py-2.5 border border-gray-200 rounded-xl focus:border-indigo-400 outline-none text-sm">
        </div>
        <div>
            <input type="date" name="date_to" value="{{ request('date_to') }}" 
                class="px-4 py-2.5 border border-gray-200 rounded-xl focus:border-indigo-400 outline-none text-sm">
        </div>
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
            🔍 Filter
        </button>
        @if(request()->hasAny(['search', 'date_from', 'date_to']))
        <a href="{{ route('admin.registrations.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-colors">
            Reset
        </a>
        @endif
    </form>
</div>

{{-- Registrations Table --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Pengguna</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Tanggal Daftar</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Modul Dibeli</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($registrations as $user)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full {{ $user->role === 'admin' ? 'bg-purple-600' : 'bg-indigo-600' }} text-white flex items-center justify-center font-bold text-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
                            <p class="text-sm text-gray-500">{{ $user->created_at->format('H:i') }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                {{ $user->cartItems->count() }} modul
                            </span>
                            @if($user->cartItems->count() > 0)
                                <span class="text-sm font-semibold text-green-600">
                                    Rp {{ number_format($user->cartItems->sum(fn($item) => $item->module->price ?? 0), 0, ',', '.') }}
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $user->role === 'admin' ? '👑 Admin' : '🎓 Peserta' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('admin.registrations.show', $user) }}" 
                            class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center text-3xl mb-4">📋</div>
                            <p class="text-gray-600 font-semibold">Tidak ada data pendaftaran</p>
                            <p class="text-gray-400 text-sm">Belum ada pengguna yang mendaftar pada periode ini</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($registrations->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $registrations->links() }}
    </div>
    @endif
</div>

@endsection