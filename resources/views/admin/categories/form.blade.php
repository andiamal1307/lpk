@extends('admin.layouts.app')

@section('title', $category ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-title', $category ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-sub', $category ? 'Perbarui data kategori' : 'Buat kategori baru')

@section('topbar-actions')
<a href="{{ route('admin.categories.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:border-gray-400 transition-colors">
    ← Kembali
</a>
@endsection

@section('content')
<div class="max-w-xl">
    <div class="bg-white border border-gray-200 rounded-2xl p-7">
        <form action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="space-y-5">
            @csrf
            @if ($category) @method('PUT') @endif

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Kategori <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $category?->name) }}" required
                    class="w-full px-4 py-2.5 text-sm border rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition-all {{ $errors->has('name') ? 'border-red-400' : 'border-gray-200' }}"
                    placeholder="contoh: Teknologi">
                @error('name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Icon --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ikon (emoji)</label>
                <input type="text" name="icon" value="{{ old('icon', $category?->icon) }}"
                    class="w-24 px-4 py-2.5 text-lg border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all"
                    placeholder="💻">
                <p class="text-xs text-gray-400 mt-1">Masukkan satu emoji sebagai ikon kategori.</p>
            </div>

            {{-- Warna Tag --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Warna Badge <span class="text-red-500">*</span></label>
                <div class="flex gap-3 flex-wrap">
                    @foreach (['violet' => ['bg-indigo-50 text-indigo-700 border-indigo-300','Indigo'], 'teal' => ['bg-teal-50 text-teal-700 border-teal-300','Teal'], 'pink' => ['bg-pink-50 text-pink-700 border-pink-300','Pink'], 'amber' => ['bg-amber-50 text-amber-700 border-amber-300','Amber']] as $val => [$cls, $label])
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="tag" value="{{ $val }}" {{ old('tag', $category?->tag ?? 'violet') === $val ? 'checked' : '' }} class="sr-only peer">
                        <span class="px-3 py-1.5 rounded-xl text-xs font-semibold border-2 border-transparent {{ $cls }} peer-checked:border-gray-400 peer-checked:shadow-sm transition-all">
                            {{ $label }}
                        </span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="3"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none resize-none transition-all"
                    placeholder="Deskripsi singkat kategori ini...">{{ old('description', $category?->description) }}</textarea>
            </div>

            {{-- Status --}}
            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                    {{ old('is_active', $category?->is_active ?? true) ? 'checked' : '' }}
                    class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                <label for="is_active" class="text-sm font-medium text-gray-700">Kategori aktif (tampil di beranda)</label>
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                    {{ $category ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-2.5 border border-gray-200 text-gray-600 text-sm font-medium rounded-xl hover:border-gray-400 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
