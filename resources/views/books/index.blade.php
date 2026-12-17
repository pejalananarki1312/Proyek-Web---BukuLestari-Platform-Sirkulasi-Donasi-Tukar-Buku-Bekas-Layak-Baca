<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-sky-700 mb-1">Koleksi BukuLestari</p>
            <h1 class="text-2xl font-bold text-sky-900">Katalog Buku</h1>
            <p class="text-sm text-slate-500 mt-1">Jelajahi buku layak baca untuk didonasikan atau ditukar.</p>
        </div>

        <a href="{{ route('books.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-sky-900 hover:bg-sky-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition w-fit">
            + Tambah Buku
        </a>
    </div>

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="mb-6 bg-teal-50 border border-teal-200 text-teal-800 text-sm px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    <!-- Kotak Pencarian & Filter Kategori -->
    <form method="GET" action="{{ route('books.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari judul atau penulis..."
               class="flex-1 rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">

        <select name="category" class="sm:w-56 rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="bg-sky-700 hover:bg-sky-800 text-white text-sm font-semibold px-5 py-2 rounded-xl transition">
            Filter
        </button>
    </form>

    <!-- Grid Kartu Buku -->
    @if ($books->isEmpty())
        <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center">
            <p class="text-slate-500 text-sm">Belum ada buku di katalog. Klik tombol <strong>+ Tambah Buku</strong> untuk mulai mengisi.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($books as $book)
                @php
                    $isOwner = (int) $book->user_id === (int) Auth::id();
                    $canManage = $isOwner || Auth::user()->role === 'admin';
                @endphp
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm flex flex-col">
                    <!-- Sampul hanya muncul kalau file gambarnya sudah di-upload -->
                    @if ($book->cover_image)
                        <div class="h-44 bg-slate-50 overflow-hidden">
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        </div>
                    @endif

                    <!-- Info Buku -->
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $book->type === 'donasi' ? 'bg-teal-50 text-teal-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ ucfirst($book->type) }}
                            </span>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $book->stock > 0 ? 'bg-sky-50 text-sky-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $book->stock > 0 ? 'Stok: ' . $book->stock : 'Habis' }}
                            </span>
                        </div>

                        <h2 class="font-bold text-sky-900 text-base leading-snug line-clamp-1">{{ $book->title }}</h2>
                        <p class="text-xs text-slate-500 mb-3">{{ $book->author }}</p>

                        <div class="text-xs text-slate-600 space-y-1 mb-4">
                            <div>Kategori: <span class="font-medium">{{ $book->category->name ?? '-' }}</span></div>
                            <div>Estimasi Nilai: <span class="font-medium">Rp {{ number_format($book->estimated_price, 0, ',', '.') }}</span></div>
                            <div>Pemilik: <span class="font-medium">{{ $book->user->name ?? '-' }}</span></div>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100 space-y-3">
                            <!-- Form pengajuan muncul untuk buku milik orang lain -->
                            @if (! $isOwner)
                                @if ($book->stock > 0)
                                    <form method="POST" action="{{ route('requests.store', $book) }}" class="space-y-2">
                                        @csrf
                                        <div class="flex gap-2">
                                            <input type="number" name="quantity" value="1" min="1" max="{{ $book->stock }}"
                                                   class="w-16 rounded-lg border-slate-300 text-xs focus:border-sky-600 focus:ring-sky-600"
                                                   title="Jumlah buku">
                                            <input type="text" name="notes" placeholder="Catatan singkat (opsional)"
                                                   class="flex-1 min-w-0 rounded-lg border-slate-300 text-xs focus:border-sky-600 focus:ring-sky-600">
                                        </div>
                                        <button type="submit"
                                                class="w-full bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold py-2 rounded-xl transition">
                                            Ajukan {{ $book->type === 'donasi' ? 'Klaim' : 'Tukar' }}
                                        </button>
                                    </form>
                                @else
                                    <p class="text-xs text-rose-600 font-medium">Stok sedang habis</p>
                                @endif
                            @endif

                            <!-- Tombol Edit / Hapus muncul untuk pemilik buku atau admin -->
                            @if ($canManage)
                                <div class="flex items-center justify-between gap-2">
                                    <a href="{{ route('books.edit', $book) }}"
                                       class="text-xs font-semibold text-sky-700 hover:text-sky-900">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('books.destroy', $book) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $books->links() }}
        </div>
    @endif
</x-app-layout>