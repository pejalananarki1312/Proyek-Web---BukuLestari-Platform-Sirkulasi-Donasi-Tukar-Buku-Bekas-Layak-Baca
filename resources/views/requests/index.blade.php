<x-app-layout>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-sky-700 mb-1">Alur Transaksi</p>
            <h1 class="text-2xl font-bold text-sky-900">Permintaan Saya</h1>
            <p class="text-sm text-slate-500 mt-1">
                Pantau status pengajuan buku dan selesaikan serah terima agar dampak literasi otomatis tercatat.
            </p>
        </div>

        <a href="{{ route('books.index') }}"
           class="inline-flex items-center justify-center bg-sky-900 hover:bg-sky-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition w-fit">
            Cari Buku Lain
        </a>
    </div>

    <!-- Notifikasi sukses / error -->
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

    @if ($errors->any())
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $badgeStyles = [
            'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
            'disetujui' => 'bg-sky-50 text-sky-700 border-sky-200',
            'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
            'selesai' => 'bg-teal-50 text-teal-700 border-teal-200',
        ];
    @endphp

    <!-- BAGIAN 1: Permintaan Masuk (untuk pemilik buku / admin) -->
    @if ($incomingRequests->isNotEmpty() || Auth::user()->role !== 'penerima')
        <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-sky-900">Permintaan Masuk</h2>
                    <p class="text-xs text-slate-500">Pengajuan dari pembaca lain untuk buku yang kamu kelola.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-sky-50 text-sky-700">
                    {{ $incomingRequests->count() }} data
                </span>
            </div>

            @if ($incomingRequests->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">
                    Belum ada permintaan masuk untuk buku kamu.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($incomingRequests as $req)
                        <div class="p-6 flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-mono text-slate-400">{{ $req->request_code }}</span>
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $badgeStyles[$req->status] ?? 'bg-slate-50 text-slate-600' }}">
                                        {{ ucfirst($req->status) }}
                                    </span>
                                </div>
                                <div class="font-bold text-sky-900">
                                    {{ $req->book?->title ?? 'Buku dihapus' }}
                                    <span class="text-sm font-normal text-slate-500">&times; {{ $req->quantity }}</span>
                                </div>
                                <div class="text-xs text-slate-600">
                                    Peminta: <span class="font-medium">{{ $req->requester?->name ?? '-' }}</span>
                                    &middot; {{ $req->created_at->locale('id')->translatedFormat('d M Y') }}
                                </div>
                                @if ($req->notes)
                                    <p class="text-xs text-slate-500 italic">Catatan: "{{ $req->notes }}"</p>
                                @endif
                                @if ($req->handover)
                                    <p class="text-xs font-semibold text-teal-700 pt-1">
                                        Tercatat di Dampak Literasi: hemat Rp {{ number_format($req->handover->cost_saved, 0, ',', '.') }}
                                        &middot; {{ number_format($req->handover->paper_saved_grams, 0, ',', '.') }} g kertas
                                    </p>
                                @endif
                            </div>

                            <!-- Aksi Pemilik Buku / Admin -->
                            <div class="shrink-0">
                                @if ($req->status === 'menunggu')
                                    <div class="flex items-center gap-2">
                                        <form method="POST" action="{{ route('requests.approve', $req) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                                                Setujui
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('requests.reject', $req) }}"
                                              onsubmit="return confirm('Yakin menolak permintaan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold px-4 py-2 rounded-xl transition">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($req->status === 'disetujui')
                                    <form method="POST" action="{{ route('requests.complete', $req) }}"
                                          class="bg-slate-50 border border-slate-200 rounded-xl p-3 flex flex-col sm:flex-row gap-2 sm:items-center">
                                        @csrf
                                        <select name="method" class="rounded-lg border-slate-300 text-xs focus:border-sky-600 focus:ring-sky-600">
                                            <option value="ambil_langsung">Ambil Langsung</option>
                                            <option value="kirim">Kirim</option>
                                        </select>
                                        <input type="text" name="recipient_review" placeholder="Catatan serah terima (opsional)"
                                               class="rounded-lg border-slate-300 text-xs focus:border-sky-600 focus:ring-sky-600">
                                        <button type="submit"
                                                class="bg-sky-900 hover:bg-sky-800 text-white text-xs font-semibold px-3 py-2 rounded-lg transition whitespace-nowrap">
                                            Selesaikan Serah Terima
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    <!-- BAGIAN 2: Riwayat Pengajuan Saya -->
    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-sky-900">Pengajuan Buku Saya</h2>
                <p class="text-xs text-slate-500">Daftar buku yang pernah kamu minta dari pengguna lain.</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700">
                {{ $myRequests->count() }} data
            </span>
        </div>

        @if ($myRequests->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">
                Kamu belum mengajukan klaim atau tukar buku apa pun. Buka
                <a href="{{ route('books.index') }}" class="text-sky-700 font-semibold hover:underline">Katalog Buku</a>
                untuk memilih bacaan.
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($myRequests as $req)
                    <div class="p-6 flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-mono text-slate-400">{{ $req->request_code }}</span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $badgeStyles[$req->status] ?? 'bg-slate-50 text-slate-600' }}">
                                    {{ ucfirst($req->status) }}
                                </span>
                            </div>
                            <div class="font-bold text-sky-900">
                                {{ $req->book?->title ?? 'Buku dihapus' }}
                                <span class="text-sm font-normal text-slate-500">&times; {{ $req->quantity }}</span>
                            </div>
                            <div class="text-xs text-slate-600">
                                Pemilik: <span class="font-medium">{{ $req->book?->user?->name ?? '-' }}</span>
                                &middot; {{ $req->created_at->locale('id')->translatedFormat('d M Y') }}
                            </div>
                            @if ($req->notes)
                                <p class="text-xs text-slate-500 italic">Catatan: "{{ $req->notes }}"</p>
                            @endif
                            @if ($req->handover)
                                <p class="text-xs font-semibold text-teal-700 pt-1">
                                    Selesai! Hemat Rp {{ number_format($req->handover->cost_saved, 0, ',', '.') }}
                                    &middot; {{ number_format($req->handover->paper_saved_grams, 0, ',', '.') }} g kertas
                                </p>
                            @endif
                        </div>

                        @if ($req->status === 'disetujui')
                            <form method="POST" action="{{ route('requests.complete', $req) }}"
                                  class="bg-slate-50 border border-slate-200 rounded-xl p-3 flex flex-col sm:flex-row gap-2 sm:items-center shrink-0">
                                @csrf
                                <select name="method" class="rounded-lg border-slate-300 text-xs focus:border-sky-600 focus:ring-sky-600">
                                    <option value="ambil_langsung">Ambil Langsung</option>
                                    <option value="kirim">Kirim</option>
                                </select>
                                <input type="text" name="recipient_review" placeholder="Tulis ulasan singkat..."
                                       class="rounded-lg border-slate-300 text-xs focus:border-sky-600 focus:ring-sky-600">
                                <button type="submit"
                                        class="bg-sky-900 hover:bg-sky-800 text-white text-xs font-semibold px-3 py-2 rounded-lg transition whitespace-nowrap">
                                    Konfirmasi Diterima
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>