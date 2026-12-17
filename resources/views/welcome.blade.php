<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'BukuLestari') }} — Berbagi Bacaan, Jaga Bumi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-sky-900 text-slate-800 relative min-h-screen">

    <!-- Background Tetap (mengisi penuh dari atas sampai bawah saat di-scroll) -->
    <div class="fixed inset-0 z-0 pointer-events-none bg-sky-900">
        <div class="absolute inset-0 bg-cover bg-no-repeat"
             style="background-image: url('{{ asset('images/hero-bg.jpg') }}'); background-position: center 65%;">
        </div>
        <!-- Lapisan transparan agar teks & kartu di depannya tetap tajam terbaca -->
        <div class="absolute inset-0"
             style="background: linear-gradient(to bottom, rgba(15, 23, 42, 0.65) 0%, rgba(12, 74, 110, 0.50) 50%, rgba(15, 23, 42, 0.72) 100%);">
        </div>
    </div>

    <!-- Semua Isi Halaman di Atas Background -->
    <div class="relative z-10">

        <!-- Pita Pengumuman Tipis Atas -->
        <div class="bg-sky-900/90 backdrop-blur-sm text-sky-50 text-xs py-2.5 px-4 text-center border-b border-white/10">
            Punya buku menganggur di rak? Sudah
            <span class="font-bold text-teal-200">{{ $distributedBooks }} buku</span>
            berpindah tangan &amp; menghemat
            <span class="font-bold text-teal-200">{{ number_format($paperSavedKg, 2, ',', '.') }} kg kertas</span>.
            <a href="{{ auth()->check() ? route('books.create') : route('register') }}"
               class="underline font-semibold ml-1 hover:text-white">
                Mulai berbagi &rarr;
            </a>
        </div>

        <!-- Navbar Putih Bersih -->
        <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-30">
            <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-sky-900 text-teal-100 font-bold text-base flex items-center justify-center">
                        B
                    </div>
                    <span class="font-serif font-bold text-xl tracking-tight text-sky-900">BukuLestari</span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-500">
                    <a href="{{ route('home') }}" class="text-sky-900 font-semibold border-b-2 border-sky-900 pb-0.5">Beranda</a>
                    <a href="#koleksi" class="hover:text-sky-900 transition">Koleksi</a>
                    <a href="#cara-kerja" class="hover:text-sky-900 transition">Cara Kerja</a>
                    <a href="#dampak" class="hover:text-sky-900 transition">Dampak</a>
                </nav>

                <div class="flex items-center gap-2 shrink-0">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="bg-sky-900 hover:bg-sky-800 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-semibold text-sky-900 hover:bg-sky-50 px-3.5 py-2 rounded-xl transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="bg-sky-900 hover:bg-sky-800 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Hero & Kotak Pilihan Etalase -->
        <section class="max-w-6xl mx-auto px-6 pt-16 pb-10 text-center">
            <span class="inline-block text-[11px] font-semibold uppercase tracking-widest text-teal-100 bg-sky-900/60 border border-teal-200/40 backdrop-blur-sm px-3.5 py-1 rounded-full mb-5">
                SDG 4 &middot; SDG 12 &middot; Sirkulasi Buku Layak Baca
            </span>

            <h1 class="font-serif text-4xl md:text-5xl font-bold tracking-tight text-white max-w-2xl mx-auto leading-tight drop-shadow-sm">
                Selamat datang di BukuLestari
            </h1>

            <p class="text-base md:text-lg text-sky-50 mt-4 max-w-xl mx-auto leading-relaxed drop-shadow-sm">
                Berbagi bacaan, memperpanjang usia buku, dan menekan limbah kertas bersama sesama pembaca.
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a href="#koleksi"
                   class="bg-white hover:bg-amber-50 text-sky-900 text-sm font-semibold px-6 py-3 rounded-xl transition shadow-md">
                    Jelajahi Koleksi
                </a>
                <a href="{{ auth()->check() ? route('books.create') : route('register') }}"
                   class="bg-sky-900/60 hover:bg-sky-900/80 backdrop-blur-sm text-white border border-white/40 text-sm font-semibold px-6 py-3 rounded-xl transition">
                    Donasikan / Tukar Buku
                </a>
            </div>

            <!-- Kotak Etalase Sampul Membulat -->
            <div class="mt-14 bg-white/95 backdrop-blur-md border border-white/70 rounded-3xl p-6 md:p-10 shadow-xl text-left">
                @if ($latestBooks->isEmpty())
                    <div class="py-12 text-center">
                        <p class="font-serif text-xl font-bold text-sky-900 mb-2">Etalase koleksi masih menunggu buku pertamamu</p>
                        <p class="text-sm text-slate-500 mb-5">Masuk lalu tambahkan buku di Katalog agar sampulnya otomatis tampil di sini.</p>
                        <a href="{{ auth()->check() ? route('books.create') : route('login') }}"
                           class="inline-block bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                            + Tambah Buku Pertama
                        </a>
                    </div>
                @else
                    <div class="flex items-center justify-between gap-2 mb-6">
                        <p class="text-xs font-semibold uppercase tracking-widest text-sky-700">Pilihan Etalase</p>
                        <a href="#koleksi" class="text-xs font-semibold text-teal-700 hover:text-teal-900">
                            Lihat semua &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                        @foreach ($latestBooks->take(4) as $book)
                            <a href="{{ auth()->check() ? route('books.index', ['search' => $book->title]) : route('login') }}"
                               class="group block bg-white border border-slate-200 hover:border-sky-300 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition hover:-translate-y-1">
                                <div class="aspect-[3/4] bg-gradient-to-br from-sky-100 via-sky-50 to-teal-50 overflow-hidden flex items-center justify-center">
                                    @if ($book->cover_image)
                                        <img src="{{ asset('storage/' . $book->cover_image) }}"
                                             alt="{{ $book->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <div class="p-4 text-center">
                                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-sky-700 mb-2">
                                                {{ $book->category?->name ?? 'Bacaan' }}
                                            </span>
                                            <span class="block font-serif font-bold text-sky-900 text-sm leading-snug line-clamp-3">
                                                {{ $book->title }}
                                            </span>
                                            <span class="block text-[11px] text-slate-500 mt-2 line-clamp-1">
                                                {{ $book->author }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- Strip Angka Dampak -->
        <section id="dampak" class="max-w-6xl mx-auto px-6 py-8">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-white/95 backdrop-blur-sm border border-white/70 rounded-2xl p-6 text-center shadow-lg">
                    <div class="text-3xl font-bold text-sky-900">{{ $availableBooks }}</div>
                    <div class="text-sm text-slate-500 mt-1">Eksemplar Buku Tersedia</div>
                </div>

                <div class="bg-white/95 backdrop-blur-sm border border-white/70 rounded-2xl p-6 text-center shadow-lg">
                    <div class="text-3xl font-bold text-teal-700">Rp {{ number_format($costSaved, 0, ',', '.') }}</div>
                    <div class="text-sm text-slate-500 mt-1">Estimasi Biaya Dihemat</div>
                </div>

                <div class="bg-white/95 backdrop-blur-sm border border-white/70 rounded-2xl p-6 text-center shadow-lg">
                    <div class="text-3xl font-bold text-amber-700">{{ number_format($paperSavedKg, 2, ',', '.') }} kg</div>
                    <div class="text-sm text-slate-500 mt-1">Kertas Terselamatkan</div>
                </div>
            </div>
        </section>

        <!-- Koleksi Terbaru -->
        <section id="koleksi" class="max-w-6xl mx-auto px-6 py-14">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8 pb-4 border-b border-white/25">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-teal-200 mb-1">Etalase Pembaca</p>
                    <h2 class="font-serif text-2xl md:text-3xl font-bold text-white drop-shadow-sm">Koleksi Terbaru</h2>
                </div>

                <a href="{{ auth()->check() ? route('books.index') : route('login') }}"
                   class="text-sm font-semibold text-teal-200 hover:text-white transition">
                    Buka katalog lengkap &rarr;
                </a>
            </div>

            @if ($latestBooks->isEmpty())
                <div class="bg-white/95 backdrop-blur-sm border border-white/70 rounded-2xl p-10 text-center text-sm text-slate-500 shadow-lg">
                    Belum ada buku tersedia saat ini.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($latestBooks as $book)
                        <article class="bg-white/95 backdrop-blur-sm border border-white/70 hover:border-sky-300 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition flex flex-col">
                            <div class="aspect-[3/4] bg-gradient-to-br from-sky-50 to-teal-50 overflow-hidden flex items-center justify-center">
                                @if ($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}"
                                         alt="{{ $book->title }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="p-5 text-center">
                                        <div class="text-[11px] font-semibold uppercase tracking-wider text-sky-700 mb-2">
                                            {{ $book->category?->name ?? 'Umum' }}
                                        </div>
                                        <div class="font-serif text-base font-bold text-sky-900 leading-snug line-clamp-3">
                                            {{ $book->title }}
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="p-4 flex-1 flex flex-col">
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $book->type === 'donasi' ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ ucfirst($book->type) }}
                                    </span>
                                    <span class="text-[11px] font-semibold text-sky-700">Stok: {{ $book->stock }}</span>
                                </div>

                                <h3 class="font-bold text-sky-900 text-sm leading-snug line-clamp-2">{{ $book->title }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5 mb-2 line-clamp-1">{{ $book->author }}</p>

                                <p class="text-xs text-teal-700 font-semibold mb-4">
                                    Hemat Rp {{ number_format($book->estimated_price, 0, ',', '.') }}
                                </p>

                                <a href="{{ auth()->check() ? route('books.index', ['search' => $book->title]) : route('login') }}"
                                   class="mt-auto text-center bg-sky-50 hover:bg-sky-900 text-sky-900 hover:text-white text-xs font-semibold py-2.5 rounded-xl transition">
                                    {{ $book->type === 'donasi' ? 'Klaim Buku' : 'Ajukan Tukar' }}
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Cara Kerja -->
        <section id="cara-kerja" class="bg-sky-900/40 backdrop-blur-sm border-y border-white/15 py-14 px-6">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-10">
                    <p class="text-xs font-semibold uppercase tracking-widest text-teal-200 mb-1">Alur Sederhana</p>
                    <h2 class="font-serif text-2xl md:text-3xl font-bold text-white drop-shadow-sm">Cara Kerja BukuLestari</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white/95 border border-white/70 rounded-2xl p-6 shadow-lg">
                        <div class="w-9 h-9 rounded-xl bg-sky-900 text-white font-bold text-sm flex items-center justify-center mb-4">1</div>
                        <h3 class="font-bold text-sky-900 mb-1.5">Unggah Buku Layak Baca</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Pilih kategori, tulis estimasi harga dan berat buku, lalu tentukan untuk didonasikan atau ditukar.
                        </p>
                    </div>

                    <div class="bg-white/95 border border-white/70 rounded-2xl p-6 shadow-lg">
                        <div class="w-9 h-9 rounded-xl bg-amber-600 text-white font-bold text-sm flex items-center justify-center mb-4">2</div>
                        <h3 class="font-bold text-sky-900 mb-1.5">Ajukan &amp; Setujui Transaksi</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Pembaca lain mengajukan permintaan. Begitu disetujui pemilik buku, stok otomatis berkurang aman.
                        </p>
                    </div>

                    <div class="bg-white/95 border border-white/70 rounded-2xl p-6 shadow-lg">
                        <div class="w-9 h-9 rounded-xl bg-teal-700 text-white font-bold text-sm flex items-center justify-center mb-4">3</div>
                        <h3 class="font-bold text-sky-900 mb-1.5">Catat Dampak Otomatis</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Setelah serah terima selesai, penghematan biaya dan berat kertas terselamatkan langsung tercatat.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Ajakan Penutup Ringkas -->
        <section class="max-w-6xl mx-auto px-6 py-14">
            <div class="bg-sky-900/80 backdrop-blur-md border border-white/20 text-white rounded-3xl p-8 md:p-12 text-center shadow-xl">
                <h2 class="font-serif text-2xl md:text-3xl font-bold mb-3">
                    Satu buku di rakmu bisa jadi awal cerita baru bagi orang lain.
                </h2>
                <p class="text-sm md:text-base text-sky-100 max-w-xl mx-auto mb-6">
                    Bergabunglah dengan BukuLestari dan pantau langsung dampak literasi dari setiap buku yang kamu bagikan.
                </p>
                <a href="{{ auth()->check() ? route('books.create') : route('register') }}"
                   class="inline-block bg-white hover:bg-amber-50 text-sky-900 text-sm font-semibold px-6 py-3 rounded-xl transition shadow-sm">
                    {{ auth()->check() ? '+ Unggah Buku Sekarang' : 'Daftar Gratis Sekarang' }}
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-sky-900/90 backdrop-blur-sm border-t border-white/10 text-sky-100 py-8 px-6">
            <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
                <div>
                    <span class="font-serif font-bold text-white text-base">BukuLestari</span>
                    <span class="text-sky-300 ml-2">Sirkulasi, donasi &amp; tukar buku bekas layak baca.</span>
                </div>
                <div class="flex items-center gap-5 text-sky-200">
                    <a href="#koleksi" class="hover:text-white transition">Koleksi</a>
                    <a href="#cara-kerja" class="hover:text-white transition">Cara Kerja</a>
                    <a href="#dampak" class="hover:text-white transition">Dampak</a>
                </div>
            </div>
        </footer>

    </div>
</body>
</html>