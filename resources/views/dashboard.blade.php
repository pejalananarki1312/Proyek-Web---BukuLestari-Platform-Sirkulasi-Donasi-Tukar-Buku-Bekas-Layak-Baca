<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-sky-700 mb-1">
                Ruang BukuLestari Kamu
            </p>
            <h1 class="text-3xl font-bold text-sky-900">
                Selamat datang, {{ Auth::user()->name }}.
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Satu buku yang berpindah tangan bisa membuka wawasan baru sekaligus menekan limbah kertas.
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm text-slate-600 shadow-sm w-fit shrink-0">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <div class="bg-gradient-to-r from-sky-50 to-teal-50 border border-sky-200 rounded-2xl p-6 md:p-8 mb-8 flex items-center justify-between gap-6">
        <div class="max-w-xl">
            <h2 class="text-lg font-bold text-sky-900 mb-2">
                Buku yang baik layak mendapat pembaca kedua.
            </h2>
            <p class="text-sm text-slate-600 leading-relaxed">
                BukuLestari menghubungkan pemilik buku dengan pelajar, mahasiswa, dan taman bacaan yang membutuhkan. Langkah kecil yang memberi dampak nyata bagi literasi dan lingkungan.
            </p>
        </div>

        <div class="hidden sm:flex w-16 h-16 rounded-2xl bg-white/80 border border-teal-200 text-teal-700 items-center justify-center shrink-0">
            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25v13m0-13C10.8 5.48 9.25 5 7.5 5S4.2 5.48 3 6.25v13C4.2 18.48 5.75 18 7.5 18s3.3.48 4.5 1.25m0-13C13.2 5.48 14.75 5 16.5 5c1.75 0 3.3.48 4.5 1.25v13C19.8 18.48 18.25 18 16.5 18c-1.75 0-3.3.48-4.5 1.25" />
            </svg>
        </div>
    </div>

    <h3 class="text-sm font-bold text-sky-900 mb-4">Ringkasan Platform</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('books.index') }}" class="block bg-white border border-slate-200 hover:border-sky-300 rounded-2xl p-6 shadow-sm transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-slate-500">Buku Tersedia</span>
                <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.25v13m0-13C10.8 5.48 9.25 5 7.5 5S4.2 5.48 3 6.25v13C4.2 18.48 5.75 18 7.5 18s3.3.48 4.5 1.25m0-13C13.2 5.48 14.75 5 16.5 5c1.75 0 3.3.48 4.5 1.25v13C19.8 18.48 18.25 18 16.5 18c-1.75 0-3.3.48-4.5 1.25" />
                    </svg>
                </span>
            </div>
            <div class="text-3xl font-bold text-sky-900 mb-1">{{ $availableBooks }}</div>
            <p class="text-xs text-slate-400">Eksemplar buku siap didonasikan atau ditukar.</p>
        </a>

        <a href="{{ route('requests.index') }}" class="block bg-white border border-slate-200 hover:border-amber-300 rounded-2xl p-6 shadow-sm transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-slate-500">Permintaan Saya</span>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                    </svg>
                </span>
            </div>
            <div class="text-3xl font-bold text-sky-900 mb-1">{{ $myRequests }}</div>
            <p class="text-xs text-slate-400">Total pengajuan klaim/tukar dari akun ini.</p>
        </a>

        <a href="{{ route('impact.index') }}" class="block bg-white border border-slate-200 hover:border-teal-300 rounded-2xl p-6 shadow-sm transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-slate-500">Buku Tersalurkan</span>
                <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                </span>
            </div>
            <div class="text-3xl font-bold text-sky-900 mb-1">{{ $distributedBooks }}</div>
            <p class="text-xs text-teal-700 font-medium">
                Hemat Rp {{ number_format($costSaved, 0, ',', '.') }} &middot; {{ number_format($paperSavedKg, 2, ',', '.') }} kg kertas &rarr;
            </p>
        </a>
    </div>
</x-app-layout>