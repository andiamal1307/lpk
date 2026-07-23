@extends('admin.layouts.app')

@section('title', $module ? 'Edit Modul' : 'Tambah Modul')
@section('page-title', $module ? 'Edit Modul' : 'Tambah Modul')
@section('page-sub', $module ? 'Perbarui data modul pelatihan' : 'Tambah modul pelatihan baru')

@section('topbar-actions')
<a href="{{ route('admin.modules.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-xl hover:border-gray-400 transition-colors">
    ← Kembali
</a>
@endsection

@section('content')
<div class="max-w-3xl">
    <div class="bg-white border border-gray-200 rounded-2xl p-7">
        <form action="{{ $module ? route('admin.modules.update', $module) : route('admin.modules.store') }}" method="POST" class="space-y-6">
            @csrf
            @if ($module) @method('PUT') @endif

            {{-- Baris 1: Judul + Kategori --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Modul <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $module?->title) }}" required
                        class="w-full px-4 py-2.5 text-sm border rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition-all {{ $errors->has('title') ? 'border-red-400' : 'border-gray-200' }}"
                        placeholder="contoh: Web Development Full Stack">
                    @error('title') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" required
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all {{ $errors->has('category_id') ? 'border-red-400' : '' }}">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $module?->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" rows="3" required
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none resize-none transition-all"
                    placeholder="Deskripsi singkat isi modul ini...">{{ old('description', $module?->description) }}</textarea>
                @error('description') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Baris: Harga asli + Harga promo --}}
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga Asli (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price_original" value="{{ old('price_original', $module?->price_original) }}" min="0" required
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all"
                        placeholder="1500000">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga Promo (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $module?->price) }}" min="0" required
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all"
                        placeholder="899000">
                </div>
            </div>

            {{-- Baris: Level + Badge + Icon --}}
            <div class="grid grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Level</label>
                    <select name="level" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all">
                        @foreach (['Pemula','Menengah','Lanjutan'] as $lvl)
                        <option value="{{ $lvl }}" {{ old('level', $module?->level ?? 'Pemula') === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Badge</label>
                    <select name="badge" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all">
                        <option value="">Tidak ada</option>
                        @foreach (['Best Seller','Terlaris','Baru'] as $b)
                        <option value="{{ $b }}" {{ old('badge', $module?->badge) === $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ikon Emoji</label>
                    <input type="text" name="icon" value="{{ old('icon', $module?->icon ?? '📚') }}"
                        class="w-full px-4 py-2.5 text-lg border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all"
                        placeholder="📚">
                </div>
            </div>

            {{-- Warna Tag --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Warna Badge Kategori</label>
                <div class="flex gap-3 flex-wrap">
                    @foreach (['violet' => 'bg-indigo-50 text-indigo-700','teal' => 'bg-teal-50 text-teal-700','pink' => 'bg-pink-50 text-pink-700','amber' => 'bg-amber-50 text-amber-700'] as $val => $cls)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="tag" value="{{ $val }}" {{ old('tag', $module?->tag ?? 'violet') === $val ? 'checked' : '' }} class="sr-only peer">
                        <span class="px-3 py-1.5 rounded-xl text-xs font-semibold border-2 border-transparent {{ $cls }} peer-checked:border-gray-400 peer-checked:shadow-sm transition-all capitalize">
                            {{ $val }}
                        </span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Stats --}}
            <div>
                <p class="text-sm font-semibold text-gray-700 mb-3">Statistik Modul</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Durasi (jam)</label>
                        <input type="number" name="duration_hours" value="{{ old('duration_hours', $module?->duration_hours ?? 0) }}" min="0"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Jumlah Video</label>
                        <input type="number" name="video_count" value="{{ old('video_count', $module?->video_count ?? 0) }}" min="0"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Peserta</label>
                        <input type="number" name="student_count" value="{{ old('student_count', $module?->student_count ?? 0) }}" min="0"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Rating (0–5)</label>
                        <input type="number" name="rating" value="{{ old('rating', $module?->rating ?? 0) }}" min="0" max="5" step="0.1"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all">
                    </div>
                </div>
            </div>

            {{-- Instruktur --}}
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Instruktur</label>
                    <input type="text" name="instructor_name" value="{{ old('instructor_name', $module?->instructor_name) }}"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all"
                        placeholder="contoh: Andi Wijaya">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jabatan Instruktur</label>
                    <input type="text" name="instructor_role" value="{{ old('instructor_role', $module?->instructor_role) }}"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all"
                        placeholder="contoh: Senior Web Developer">
                </div>
            </div>

            {{-- Gradient thumbnail --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Gradient Thumbnail</label>
                <input type="text" name="thumbnail_gradient" value="{{ old('thumbnail_gradient', $module?->thumbnail_gradient ?? 'from-indigo-900 via-indigo-700 to-violet-600') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-indigo-400 outline-none transition-all font-mono"
                    placeholder="from-indigo-900 via-indigo-700 to-violet-600">
                <p class="text-xs text-gray-400 mt-1">Gunakan kelas Tailwind gradient, contoh: <code class="bg-gray-100 px-1 rounded">from-indigo-900 via-indigo-700 to-violet-600</code></p>
            </div>

            {{-- Status --}}
            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                    {{ old('is_active', $module?->is_active ?? true) ? 'checked' : '' }}
                    class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                <label for="is_active" class="text-sm font-medium text-gray-700">Modul aktif (tampil di beranda)</label>
            </div>

            <div class="pt-2 flex gap-3">
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                    {{ $module ? 'Simpan Perubahan' : 'Tambah Modul' }}
                </button>
                <a href="{{ route('admin.modules.index') }}" class="px-6 py-2.5 border border-gray-200 text-gray-600 text-sm font-medium rounded-xl hover:border-gray-400 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
