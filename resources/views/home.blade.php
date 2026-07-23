<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LPK Nusantara Skill — Lembaga Pelatihan Kerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900 antialiased">

{{-- ═══════════ NAVBAR ═══════════ --}}
<nav class="sticky top-0 z-50 bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-16">

        {{-- Brand --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white text-sm font-bold">🎓</div>
            <span class="font-extrabold text-gray-900">LPK <span class="text-indigo-600">Nusantara</span></span>
        </a>

        {{-- Nav Links --}}
        <div class="hidden md:flex items-center gap-1">
            <a href="#beranda" class="nav-link px-3 py-1.5 rounded-lg text-sm font-semibold text-indigo-600 bg-indigo-50">Beranda</a>
            <a href="#program" class="nav-link px-3 py-1.5 rounded-lg text-sm font-medium text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Program</a>
            <a href="#modul" class="nav-link px-3 py-1.5 rounded-lg text-sm font-medium text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Modul</a>
            <a href="#testimoni" class="nav-link px-3 py-1.5 rounded-lg text-sm font-medium text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Testimoni</a>
            <a href="#tentang" class="nav-link px-3 py-1.5 rounded-lg text-sm font-medium text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Tentang Kami</a>
        </div>

        {{-- CTA --}}
        <div class="flex items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-200 rounded-lg hover:border-indigo-400 hover:text-indigo-600 transition-colors">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-200 rounded-lg hover:border-indigo-400 hover:text-indigo-600 transition-colors">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors">Daftar Gratis</a>
            @endauth
        </div>
    </div>
</nav>

{{-- ═══════════ HERO ═══════════ --}}
<section id="beranda" class="max-w-7xl mx-auto px-6 py-20 flex flex-col md:flex-row items-center gap-16">

    {{-- Left --}}
    <div class="flex-1 max-w-xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold uppercase tracking-wide mb-6">
            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
            Platform Sertifikasi &amp; Pembelajaran
        </div>
        <h1 class="text-5xl font-extrabold leading-tight tracking-tight text-gray-900 mb-5">
            Tingkatkan potensi,<br>
            dapatkan <span class="text-indigo-600">sertifikat</span>,<br>
            wujudkan karir impian.
        </h1>
        <p class="text-gray-500 text-base leading-relaxed mb-8 max-w-md">
            Ikuti berbagai program berkualitas, selesaikan tantangan, dan miliki sertifikat resmi yang diakui oleh industri untuk masa depan yang lebih cerah.
        </p>
        <div class="flex flex-wrap items-center gap-3 mb-12">
            <a href="#modul" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                Jelajahi Program →
            </a>
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:border-indigo-400 hover:text-indigo-600 transition-colors">
                <span class="w-6 h-6 rounded-full border border-current flex items-center justify-center text-xs">▶</span>
                Cara Kerja
            </a>
        </div>
        <div class="flex items-center gap-8">
            <div>
                <p class="text-2xl font-extrabold text-gray-900">150<span class="text-indigo-600">+</span></p>
                <p class="text-xs text-gray-500 mt-0.5">Program berkualitas</p>
            </div>
            <div class="w-px h-8 bg-gray-200"></div>
            <div>
                <p class="text-2xl font-extrabold text-gray-900">5.000<span class="text-indigo-600">+</span></p>
                <p class="text-xs text-gray-500 mt-0.5">Alumni berhasil</p>
            </div>
            <div class="w-px h-8 bg-gray-200"></div>
            <div>
                <p class="text-2xl font-extrabold text-gray-900">30<span class="text-indigo-600">+</span></p>
                <p class="text-xs text-gray-500 mt-0.5">Kategori program</p>
            </div>
        </div>
    </div>

    {{-- Right — ilustrasi --}}
    <div class="flex-1 relative hidden md:flex items-center justify-center h-96 overflow-hidden">
        {{-- Blob bg --}}
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-80 h-80 rounded-full bg-gradient-to-br from-indigo-50 to-violet-100 opacity-70"></div>
        </div>
        {{-- Dots deco --}}
        <div class="absolute top-4 right-4 grid grid-cols-5 gap-2 opacity-40">
            @for ($i = 0; $i < 15; $i++)
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-300 block animate-pulse" style="animation-delay:{{ $i * 0.1 }}s"></span>
            @endfor
        </div>
        <div class="absolute bottom-4 left-0 grid grid-cols-5 gap-2 opacity-40">
            @for ($i = 0; $i < 15; $i++)
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-300 block animate-pulse" style="animation-delay:{{ $i * 0.1 }}s"></span>
            @endfor
        </div>
        {{-- Sertifikat card --}}
        <div class="relative z-10 bg-white rounded-2xl shadow-2xl p-6 w-52 text-center transform hover:scale-105 transition-transform duration-300">
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Sertifikat Resmi</p>
            <p class="text-sm font-bold text-gray-800 mb-1">SERTIFIKAT</p>
            <p class="text-xs text-gray-400 mb-3">Diberikan kepada</p>
            <p class="font-serif italic text-lg text-indigo-600 border-b border-gray-100 pb-3 mb-3">Andi Pratama</p>
            <p class="text-3xl mb-2 animate-bounce">🥇</p>
            <div class="flex justify-center gap-2">
                <span class="px-2 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-indigo-700">BNSP</span>
                <span class="px-2 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-indigo-700">Diakui Industri</span>
            </div>
        </div>
        {{-- Float card atas --}}
        <div class="absolute top-8 -right-4 z-20 bg-white rounded-xl shadow-lg px-3 py-2.5 flex items-center gap-2.5 min-w-40 animate-float">
            <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-base">🛡️</div>
            <div>
                <p class="text-xs font-bold text-gray-800">Sertifikat Resmi</p>
                <p class="text-xs text-gray-400">Diakui Industri</p>
            </div>
        </div>
        {{-- Float card bawah --}}
        <div class="absolute bottom-12 -right-8 z-20 bg-white rounded-xl shadow-lg px-3 py-2.5 flex items-center gap-2.5 min-w-44 animate-float-delayed">
            <div class="w-8 h-8 rounded-lg bg-teal-50 flex items-center justify-center text-base">✅</div>
            <div>
                <p class="text-xs font-bold text-gray-800">Asesmen selesai</p>
                <p class="text-xs font-semibold text-teal-500">Kompeten · 3 menit lalu</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════ KEUNGGULAN ═══════════ --}}
<section id="program" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600 mb-2">Mengapa Kami</p>
            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Lebih dari sekadar pelatihan</h2>
            <p class="text-gray-500 max-w-lg mx-auto">Kami merancang pengalaman belajar yang relevan dengan kebutuhan industri nyata.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ([
                ['📜','Sertifikat BNSP','Sertifikat resmi yang diakui pemerintah dan ratusan perusahaan mitra kami di seluruh Indonesia.'],
                ['👨‍🏫','Instruktur Profesional','Diajarkan langsung oleh praktisi industri aktif dengan pengalaman lebih dari 10 tahun.'],
                ['💻','Belajar Online & Offline','Akses modul kapan saja lewat platform digital kami, atau hadir langsung di kelas.'],
                ['💼','Penempatan Kerja','Terhubung langsung dengan 200+ perusahaan mitra untuk membuka peluang karir terbaik.'],
                ['🔄','Konten Selalu Update','Materi diperbarui secara berkala mengikuti tren dan kebutuhan industri terkini.'],
                ['💬','Dukungan Mentor','Akses sesi konsultasi dengan mentor berpengalaman selama masa pelatihan berlangsung.'],
            ] as [$icon, $title, $desc])
            <div class="bg-white border border-gray-200 rounded-2xl p-6 hover:border-indigo-400 hover:shadow-md transition-all">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center text-xl mb-4">{{ $icon }}</div>
                <h3 class="text-sm font-bold text-gray-900 mb-2">{{ $title }}</h3>
                <p class="text-xs text-gray-500 leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ MODUL ═══════════ --}}
<section id="modul" class="py-24 bg-gradient-to-br from-gray-50 via-white to-indigo-50/30 overflow-hidden relative">
    {{-- Background Pattern --}}
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, #4f46e5 1px, transparent 0); background-size: 40px 40px;"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-6 relative">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-12">
            <div class="text-center sm:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold uppercase tracking-wide mb-4">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                    Katalog Premium
                </div>
                <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4 leading-tight">
                    Modul Pelatihan
                    <span class="text-transparent bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text">Terpopuler</span>
                </h2>
                <p class="text-gray-600 text-lg max-w-2xl leading-relaxed">
                    Pilih dari 150+ modul berkualitas tinggi yang telah terbukti menghasilkan profesional bersertifikat di berbagai industri.
                </p>
            </div>
            @auth
            <div class="flex flex-col items-center sm:items-end gap-3">
                <a href="{{ route('dashboard') }}" class="group relative inline-flex items-center gap-3 px-6 py-3.5 bg-white border-2 border-gray-200 rounded-2xl text-sm font-semibold text-gray-700 hover:border-indigo-400 hover:text-indigo-600 hover:shadow-lg transition-all duration-300 self-start shrink-0">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-lg group-hover:scale-110 transition-transform">
                        🛒
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 leading-none mb-0.5">Keranjang Anda</p>
                        <p class="font-bold leading-none">Daftar Pembelian</p>
                    </div>
                    <span id="cart-count-badge" class="absolute -top-2 -right-2 min-w-6 h-6 px-1.5 rounded-full bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-bold flex items-center justify-center shadow-lg animate-pulse {{ auth()->user()->cartItems()->count() === 0 ? 'hidden' : '' }}">
                        {{ auth()->user()->cartItems()->count() }}
                    </span>
                </a>
                <p class="text-xs text-gray-400 text-center sm:text-right">
                    💡 <strong>{{ auth()->user()->cartItems()->count() }}</strong> modul dalam keranjang
                </p>
            </div>
            @endauth
        </div>

        {{-- Filter bar --}}
        <div class="filter-bar flex flex-wrap items-center gap-4 mb-12 rounded-3xl p-5 shadow-xl backdrop-blur-sm border border-white/20">
            <div class="relative flex-1 min-w-64">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-indigo-400">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-full h-full">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input id="search-input" type="text" placeholder="Cari modul pelatihan yang Anda inginkan..."
                    class="w-full pl-12 pr-4 py-3.5 text-sm border-0 rounded-2xl focus:ring-2 focus:ring-indigo-200 outline-none placeholder:text-gray-400 bg-white shadow-inner">
            </div>
            
            <div class="hidden sm:block w-px h-6 bg-gray-300"></div>
            
            @php $categories_filter = $modules->pluck('category.name')->filter()->unique()->sort()->values(); @endphp
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-600 font-semibold whitespace-nowrap">📂 Kategori</span>
                <select id="filter-category" class="px-4 py-3 text-sm border-0 rounded-2xl bg-white shadow-inner focus:ring-2 focus:ring-indigo-200 outline-none text-gray-700 font-medium cursor-pointer min-w-32">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories_filter as $catName)
                        <option value="{{ $catName }}">{{ $catName }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-600 font-semibold whitespace-nowrap">📊 Level</span>
                <select id="filter-level" class="px-4 py-3 text-sm border-0 rounded-2xl bg-white shadow-inner focus:ring-2 focus:ring-indigo-200 outline-none text-gray-700 font-medium cursor-pointer">
                    <option value="">Semua Level</option>
                    <option>Pemula</option><option>Menengah</option><option>Lanjutan</option>
                </select>
            </div>
            
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-600 font-semibold whitespace-nowrap">🔄 Urutkan</span>
                <select id="filter-sort" class="px-4 py-3 text-sm border-0 rounded-2xl bg-white shadow-inner focus:ring-2 focus:ring-indigo-200 outline-none text-gray-700 font-medium cursor-pointer">
                    <option value="newest">Terbaru</option>
                    <option value="popular">Terpopuler</option>
                    <option value="price-low">Harga Terendah</option>
                    <option value="price-high">Harga Tertinggi</option>
                    <option value="rating">Rating Tertinggi</option>
                </select>
            </div>
        </div>

        {{-- Toast --}}
        <div id="toast" class="hidden fixed bottom-6 right-6 z-50 flex items-center gap-3 px-6 py-4 bg-gray-900 text-white text-sm rounded-2xl shadow-2xl border border-gray-700">
            <span id="toast-icon" class="text-lg">✅</span>
            <span id="toast-msg" class="font-medium">Berhasil ditambahkan ke keranjang!</span>
        </div>

        @php
            $tagColors   = [
                'violet' => 'bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-700 border border-indigo-200',
                'teal' => 'bg-gradient-to-r from-teal-50 to-emerald-50 text-teal-700 border border-teal-200',
                'pink' => 'bg-gradient-to-r from-pink-50 to-rose-50 text-pink-700 border border-pink-200',
                'amber' => 'bg-gradient-to-r from-amber-50 to-orange-50 text-amber-700 border border-amber-200'
            ];
            $badgeColors = [
                'Best Seller' => 'bg-gradient-to-r from-orange-500 to-red-500',
                'Terlaris' => 'bg-gradient-to-r from-teal-500 to-emerald-500',
                'Baru' => 'bg-gradient-to-r from-indigo-500 to-purple-500'
            ];
            $boughtIds   = auth()->check() ? auth()->user()->cartItems()->pluck('module_id')->toArray() : [];
        @endphp

        {{-- Empty state --}}
        @if ($modules->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 text-center bg-white rounded-3xl border-2 border-dashed border-gray-300 shadow-inner">
            <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center text-4xl mb-6 animate-bounce">📚</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Belum Ada Modul Tersedia</h3>
            <p class="text-gray-500 max-w-md mb-6 leading-relaxed">Admin belum menambahkan modul pelatihan. Modul akan segera hadir untuk memberikan pengalaman belajar terbaik.</p>
            @auth @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.modules.create') }}" class="btn-primary inline-flex items-center gap-2 px-6 py-3 text-white text-sm font-semibold rounded-2xl shadow-lg">
                <span class="text-lg">➕</span> Tambah Modul Pertama
            </a>
            @endif @endauth
        </div>
        @else

        <div id="modules-grid" class="modules-grid">
            @foreach ($modules as $module)
            @php
                $alreadyBought = in_array($module->id, $boughtIds);
                $discount  = $module->price_original > 0 ? round((1 - $module->price / $module->price_original) * 100) : 0;
                $tc        = $tagColors[$module->tag] ?? 'bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-700 border border-indigo-200';
                $bc        = $badgeColors[$module->badge] ?? 'bg-gradient-to-r from-gray-500 to-gray-600';
                $catName   = $module->category->name ?? '—';
                $initials  = collect(explode(' ', $module->instructor_name ?? ''))->map(fn($w)=>strtoupper($w[0]??''))->take(2)->implode('');
            @endphp
            <div class="module-card group bg-white rounded-3xl overflow-hidden border-2 border-gray-100 hover:border-indigo-200 transition-all duration-500 flex flex-col animate-card-float"
                 data-title="{{ strtolower($module->title) }}" data-category="{{ $catName }}"
                 data-level="{{ $module->level }}" data-price="{{ $module->price }}"
                 data-rating="{{ $module->rating }}" data-students="{{ $module->student_count }}"
                 style="animation-delay: {{ $loop->index * 0.1 }}s">

                {{-- Thumbnail --}}
                <div class="relative h-52 bg-gradient-to-br {{ $module->thumbnail_gradient ?? 'from-indigo-900 via-indigo-700 to-violet-600' }} overflow-hidden shrink-0">
                    {{-- Pattern overlay --}}
                    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
                    
                    {{-- Background Icon --}}
                    <div class="absolute inset-0 flex items-center justify-center text-9xl opacity-10 select-none transform group-hover:scale-110 transition-transform duration-700">{{ $module->icon }}</div>
                    
                    {{-- Main Icon --}}
                    <div class="absolute inset-0 flex items-center justify-center text-7xl select-none drop-shadow-2xl transform group-hover:scale-105 group-hover:rotate-3 transition-all duration-500">{{ $module->icon }}</div>
                    
                    {{-- Floating decorations --}}
                    <div class="absolute top-4 right-4 w-3 h-3 bg-white/20 rounded-full animate-pulse"></div>
                    <div class="absolute bottom-6 left-6 w-2 h-2 bg-white/30 rounded-full animate-pulse" style="animation-delay: 0.5s"></div>
                    
                    {{-- Badge --}}
                    @if ($module->badge)
                    <div class="absolute top-4 left-4 flex items-center gap-2 px-3 py-1.5 {{ $bc }} text-white text-xs font-bold rounded-xl shadow-lg badge-glow">
                        {{ $module->badge === 'Best Seller' ? '🏆' : ($module->badge === 'Terlaris' ? '🔥' : '✨') }} 
                        <span class="font-extrabold">{{ $module->badge }}</span>
                    </div>
                    @endif
                    
                    {{-- Discount --}}
                    @if ($discount > 0)
                    <div class="absolute top-4 right-4 px-3 py-1.5 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-black rounded-xl shadow-lg animate-pulse">
                        -{{ $discount }}%
                    </div>
                    @endif
                    
                    {{-- Stats overlay --}}
                    <div class="absolute bottom-0 inset-x-0 flex items-center justify-between px-5 py-3 bg-gradient-to-t from-black/70 via-black/40 to-transparent text-white text-xs">
                        <div class="flex items-center gap-4">
                            <span class="flex items-center gap-1.5 font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                </svg> 
                                {{ $module->duration_hours }}j
                            </span>
                            <span class="flex items-center gap-1.5 font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <rect x="2" y="3" width="20" height="14" rx="2"/><path d="m8 21 4-4 4 4"/>
                                </svg> 
                                {{ $module->video_count }} video
                            </span>
                        </div>
                        <span class="flex items-center gap-1.5 font-semibold bg-white/20 rounded-lg px-2 py-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            </svg> 
                            {{ number_format($module->student_count) }}+
                        </span>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-6 flex flex-col flex-1">
                    {{-- Category Tag --}}
                    <span class="self-start px-3 py-1.5 rounded-xl text-xs font-bold {{ $tc }} mb-4">{{ $catName }}</span>
                    
                    {{-- Title --}}
                    <h3 class="text-lg font-black text-gray-900 mb-2 leading-tight line-clamp-2 group-hover:text-indigo-600 transition-colors">{{ $module->title }}</h3>
                    
                    {{-- Description --}}
                    <p class="text-sm text-gray-600 leading-relaxed mb-5 flex-1 line-clamp-3">{{ $module->description }}</p>

                    {{-- Instructor --}}
                    @if ($module->instructor_name)
                    <div class="flex items-center gap-3 mb-5 p-3 rounded-2xl bg-gray-50 border border-gray-100">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center text-sm font-bold shrink-0 shadow-lg">{{ $initials }}</div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-gray-900 truncate leading-tight">{{ $module->instructor_name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $module->instructor_role }}</p>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <span class="text-sm font-bold text-gray-800">{{ $module->rating }}</span>
                            <span class="text-xs text-gray-400">({{ number_format($module->rating_count) }})</span>
                        </div>
                    </div>
                    @endif

                    {{-- Price & Action --}}
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100">
                        <div class="flex flex-col">
                            @if($module->price_original > 0 && $module->price_original != $module->price)
                            <p class="text-sm text-gray-400 line-through font-medium leading-none mb-1">{{ $module->price_original_formatted }}</p>
                            @endif
                            <p class="text-xl font-black text-gray-900 leading-none price-highlight">{{ $module->price_formatted }}</p>
                        </div>
                        
                        @if ($alreadyBought)
                            <div class="flex items-center gap-2 px-4 py-3 text-sm font-bold text-teal-700 bg-gradient-to-r from-teal-50 to-emerald-50 border-2 border-teal-200 rounded-xl">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg> 
                                Sudah Dibeli
                            </div>
                        @else
                            <button onclick="addToCart({{ $module->id }}, this)"
                                class="cart-btn btn-primary inline-flex items-center gap-2 px-5 py-3 text-sm font-bold text-white rounded-xl shadow-lg group-hover:shadow-xl transition-all duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah ke Keranjang
                            </button>
                        @endif
                    </div>

                    {{-- Tags --}}
                    <div class="flex items-center flex-wrap gap-2 mt-4 pt-4 border-t border-gray-100">
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-xs font-semibold rounded-lg border border-indigo-100">{{ $module->level }}</span>
                        <span class="px-3 py-1 bg-purple-50 text-purple-600 text-xs font-semibold rounded-lg border border-purple-100">{{ $module->video_count }} Sesi</span>
                        <span class="px-3 py-1 bg-teal-50 text-teal-600 text-xs font-semibold rounded-lg border border-teal-100">Sertifikat BNSP</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div id="no-result" class="hidden text-center py-16">
            <p class="text-4xl mb-3">🔍</p>
            <p class="text-gray-600 font-semibold mb-1">Tidak ada hasil</p>
            <p class="text-gray-400 text-sm">Coba kata kunci atau filter yang berbeda.</p>
        </div>
        @endif

        <div class="text-center mt-10">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                    Lihat Daftar Beli Saya →
                </a>
            @else
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                    Daftar untuk Mulai Beli →
                </a>
            @endauth
        </div>
    </div>
</section>

{{-- ═══════════ TESTIMONI ═══════════ --}}
<section id="testimoni" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <p class="text-xs font-bold uppercase tracking-widest text-indigo-600 mb-2">Testimoni</p>
            <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Kata alumni kami</h2>
            <p class="text-gray-500 max-w-lg mx-auto">Ribuan peserta telah membuktikan manfaat nyata dari pelatihan LPK Nusantara Skill.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ([
                ['R','Rizky Pratama','Junior Developer — PT Teknologi Maju','bg-indigo-600','"Modul Web Development-nya sangat lengkap dan langsung praktek. Dua bulan selesai, langsung dapat kerja di startup teknologi."'],
                ['S','Sari Dewi','Digital Marketer — PT Media Kreatif','bg-teal-500','"Instrukturnya sabar dan materi selalu relevan. Sertifikat BNSP dari sini sangat membantu saat melamar kerja ke perusahaan besar."'],
                ['A','Ahmad Fauzi','UI/UX Designer — Freelance','bg-amber-500','"Platform belajarnya mudah diakses. Saya bisa belajar sambil kerja paruh waktu. Investasi terbaik yang pernah saya buat."'],
            ] as [$initial, $name, $role, $avatarColor, $quote])
            <div class="bg-white border border-gray-200 rounded-2xl p-6">
                <div class="text-amber-400 text-sm tracking-wide mb-3">★★★★★</div>
                <blockquote class="text-sm text-gray-500 leading-relaxed italic mb-5">{{ $quote }}</blockquote>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full {{ $avatarColor }} text-white flex items-center justify-center font-bold text-sm flex-shrink-0">{{ $initial }}</div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">{{ $name }}</p>
                        <p class="text-xs text-gray-400">{{ $role }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════ FOOTER ═══════════ --}}
<footer class="bg-slate-900 text-slate-400 py-14">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-10">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 rounded-lg bg-indigo-600 flex items-center justify-center text-white text-xs">🎓</div>
                    <span class="font-extrabold text-white text-sm">LPK Nusantara Skill</span>
                </div>
                <p class="text-xs leading-relaxed max-w-xs">Lembaga Pelatihan Kerja bersertifikat BNSP yang berdedikasi mencetak tenaga kerja profesional sejak 2015.</p>
            </div>
            @foreach ([
                ['Pelatihan', ['Teknologi & IT','Bisnis & Manajemen','Desain Kreatif','Bahasa Asing']],
                ['Perusahaan', ['Tentang Kami','Instruktur','Blog','Karir']],
                ['Kontak', ['📍 Jakarta, Indonesia','📞 (021) 1234-5678','✉️ info@lpknusantara.id']],
            ] as [$heading, $links])
            <div>
                <h4 class="text-xs font-bold text-white uppercase tracking-widest mb-4">{{ $heading }}</h4>
                <ul class="space-y-2.5">
                    @foreach ($links as $link)
                    <li><a href="#" class="text-xs text-slate-400 hover:text-white transition-colors">{{ $link }}</a></li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>
        <div class="border-t border-slate-800 pt-6 text-center text-xs">
            © {{ date('Y') }} LPK Nusantara Skill. Hak cipta dilindungi. Terdaftar di Kemnaker RI.
        </div>
    </div>
</footer>

<script>
    // ── Filter & Search ──
    function applyFilters() {
        const search   = document.getElementById('search-input')?.value.toLowerCase() ?? '';
        const category = document.getElementById('filter-category')?.value ?? '';
        const level    = document.getElementById('filter-level')?.value ?? '';
        const sort     = document.getElementById('filter-sort')?.value ?? 'newest';
        const grid     = document.getElementById('modules-grid');
        const noResult = document.getElementById('no-result');
        if (!grid) return;

        let cards = [...grid.querySelectorAll('.module-card')];

        // Filter
        cards.forEach(card => {
            const titleMatch    = !search   || card.dataset.title.includes(search);
            const catMatch      = !category || card.dataset.category === category;
            const levelMatch    = !level    || card.dataset.level === level;
            card.style.display  = (titleMatch && catMatch && levelMatch) ? '' : 'none';
        });

        // Sort
        const visible = cards.filter(c => c.style.display !== 'none');
        visible.sort((a, b) => {
            if (sort === 'price-low')  return +a.dataset.price   - +b.dataset.price;
            if (sort === 'price-high') return +b.dataset.price   - +a.dataset.price;
            if (sort === 'rating')     return +b.dataset.rating  - +a.dataset.rating;
            if (sort === 'popular')    return +b.dataset.students - +a.dataset.students;
            return 0;
        });
        visible.forEach(c => grid.appendChild(c));

        noResult.classList.toggle('hidden', visible.length > 0);
    }

    document.getElementById('search-input')?.addEventListener('input', applyFilters);
    document.getElementById('filter-category')?.addEventListener('change', applyFilters);
    document.getElementById('filter-level')?.addEventListener('change', applyFilters);
    document.getElementById('filter-sort')?.addEventListener('change', applyFilters);

    // ── Cart AJAX ──
    const CART_ROUTE_BASE = '{{ url("/cart") }}';
    const CSRF            = '{{ csrf_token() }}';

    function addToCart(moduleId, btn) {
        const originalContent = btn.innerHTML;
        
        // Loading state with animation
        btn.disabled = true;
        btn.innerHTML = `
            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Menambahkan...</span>
        `;
        btn.classList.add('opacity-70', 'cursor-wait');

        fetch(`${CART_ROUTE_BASE}/${moduleId}`, {
            method:  'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept':       'application/json',
            },
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'unauthenticated') {
                window.location.href = data.redirect;
                return;
            }
            if (data.status === 'success') {
                // Success state
                btn.outerHTML = `
                    <div class="flex items-center gap-2 px-4 py-3 text-sm font-bold text-teal-700 bg-gradient-to-r from-teal-50 to-emerald-50 border-2 border-teal-200 rounded-xl animate-scale-bounce">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg> 
                        Sudah Dibeli
                    </div>
                `;
                updateCartBadge(data.count);
                showToast('🎉', data.message || 'Berhasil ditambahkan ke keranjang!');
            } else {
                // Error state - restore button
                btn.disabled = false;
                btn.innerHTML = originalContent;
                btn.classList.remove('opacity-70', 'cursor-wait');
                showToast('ℹ️', data.message || 'Modul sudah ada di keranjang.');
            }
        })
        .catch(error => {
            console.error('Cart error:', error);
            // Error state - restore button
            btn.disabled = false;
            btn.innerHTML = originalContent;
            btn.classList.remove('opacity-70', 'cursor-wait');
            showToast('❌', 'Terjadi kesalahan, silakan coba lagi.');
        });
    }

    function updateCartBadge(count) {
        const badge = document.getElementById('cart-count-badge');
        if (!badge) return;
        
        // Add animation
        badge.classList.add('animate-scale-bounce');
        setTimeout(() => badge.classList.remove('animate-scale-bounce'), 300);
        
        badge.textContent = count;
        badge.classList.toggle('hidden', count === 0);
    }

    function showToast(icon, msg) {
        const toast = document.getElementById('toast');
        const toastIcon = document.getElementById('toast-icon');
        const toastMsg = document.getElementById('toast-msg');
        
        toastIcon.textContent = icon;
        toastMsg.textContent = msg;
        
        // Enhanced toast animations
        toast.classList.remove('hidden');
        toast.classList.add('toast-enter');
        
        requestAnimationFrame(() => {
            toast.classList.remove('toast-enter');
            toast.classList.add('toast-show');
        });
        
        setTimeout(() => {
            toast.classList.remove('toast-show');
            toast.classList.add('toast-exit');
            setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('toast-exit');
            }, 200);
        }, 3500);
    }

    // ── Scroll spy ──
    const sections = document.querySelectorAll('section[id]');
    const navLinks  = document.querySelectorAll('.nav-link');

    function setActive() {
        let current = '';
        sections.forEach(sec => {
            if (sec.getBoundingClientRect().top <= 80) current = sec.id;
        });
        navLinks.forEach(link => {
            const isActive = link.getAttribute('href') === '#' + current || (!current && link.getAttribute('href') === '#beranda');
            link.classList.toggle('text-indigo-600', isActive);
            link.classList.toggle('bg-indigo-50', isActive);
            link.classList.toggle('font-semibold', isActive);
            link.classList.toggle('text-gray-500', !isActive);
        });
        if (![...navLinks].some(l => l.classList.contains('text-indigo-600'))) {
            const first = document.querySelector('.nav-link[href="#beranda"]');
            if (first) { first.classList.add('text-indigo-600','bg-indigo-50','font-semibold'); first.classList.remove('text-gray-500'); }
        }
    }
    setActive();
    window.addEventListener('scroll', setActive, { passive: true });
    navLinks.forEach(link => {
        link.addEventListener('click', e => {
            const href = link.getAttribute('href');
            if (href.startsWith('#')) {
                e.preventDefault();
                document.querySelector(href)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>

</body>
</html>
