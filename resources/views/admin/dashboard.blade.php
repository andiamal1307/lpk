@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-sub', 'Selamat datang kembali, ' . auth()->user()->name)

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-2xl">📚</div>
        <div>
            <p class="text-2xl font-extrabold text-gray-900">{{ $stats['modules'] }}</p>
            <p class="text-sm font-semibold text-gray-600">Total Modul</p>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center text-2xl">🏷️</div>
        <div>
            <p class="text-2xl font-extrabold text-gray-900">{{ $stats['categories'] }}</p>
            <p class="text-sm font-semibold text-gray-600">Total Kategori</p>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-2xl">👥</div>
        <div>
            <p class="text-2xl font-extrabold text-gray-900">{{ $stats['users'] }}</p>
            <p class="text-sm font-semibold text-gray-600">Total Peserta</p>
        </div>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded-2xl p-10 flex flex-col items-center text-center">
    <div class="w-16 h-16 rounded-2xl bg-indigo-50 flex items-center justify-center text-4xl mb-4">🚧</div>
    <h2 class="text-lg font-bold text-gray-900 mb-2">Dashboard Sedang Dikembangkan</h2>
    <p class="text-sm text-gray-500 max-w-sm mb-4">Kelola modul dan kategori pelatihan melalui menu di sidebar kiri.</p>
    <div class="flex gap-3">
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 text-sm font-semibold text-indigo-600 bg-indigo-50 rounded-xl hover:bg-indigo-100 transition-colors">Kelola Kategori</a>
        <a href="{{ route('admin.modules.index') }}" class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition-colors">Kelola Modul</a>
    </div>
</div>
@endsection
