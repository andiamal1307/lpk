@extends('admin.layouts.app')

@section('title', 'Modul Pelatihan')
@section('page-title', 'Modul Pelatihan')
@section('page-sub', 'Kelola semua modul pelatihan')

@section('topbar-actions')
<a href="{{ route('admin.modules.create') }}"
   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition-colors">
    + Tambah Modul
</a>
@endsection

@section('content')
@php
$tagColors = [
    'violet' => 'bg-indigo-50 text-indigo-700',
    'teal'   => 'bg-teal-50 text-teal-700',
    'pink'   => 'bg-pink-50 text-pink-700',
    'amber'  => 'bg-amber-50 text-amber-700',
];
$badgeColors = [
    'Best Seller' => 'bg-orange-100 text-orange-700',
    'Terlaris'    => 'bg-teal-100 text-teal-700',
    'Baru'        => 'bg-indigo-100 text-indigo-700',
];
@endphp

<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50">
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wide">#</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wide">Modul</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wide">Kategori</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wide">Harga</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wide">Badge</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wide">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($modules as $module)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-4 text-gray-400">{{ $loop->iteration }}</td>
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $module->thumbnail_gradient ?? 'from-indigo-500 to-violet-600' }} flex items-center justify-center text-xl flex-shrink-0">
                            {{ $module->icon }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900 leading-tight">{{ $module->title }}</p>
                            <p class="text-xs text-gray-400">{{ $module->level }} · {{ $module->duration_hours }} jam · {{ $module->video_count }} video</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $tagColors[$module->tag] ?? 'bg-gray-100' }}">
                        {{ $module->category->name ?? '-' }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    <p class="font-bold text-gray-900">{{ $module->price_formatted }}</p>
                    <p class="text-xs text-gray-400 line-through">{{ $module->price_original_formatted }}</p>
                </td>
                <td class="px-5 py-4">
                    @if ($module->badge)
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeColors[$module->badge] ?? 'bg-gray-100' }}">
                        {{ $module->badge }}
                    </span>
                    @else
                    <span class="text-gray-300">—</span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    @if ($module->is_active)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-50 text-teal-700">Aktif</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">Nonaktif</span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.modules.edit', $module) }}"
                           class="px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                            Edit
                        </a>
                        <form action="{{ route('admin.modules.destroy', $module) }}" method="POST"
                              onsubmit="return confirm('Hapus modul {{ $module->title }}?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-400">
                    Belum ada modul. <a href="{{ route('admin.modules.create') }}" class="text-indigo-600 font-semibold">Tambah sekarang →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
