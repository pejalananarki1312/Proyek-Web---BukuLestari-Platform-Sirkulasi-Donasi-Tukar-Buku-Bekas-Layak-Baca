<x-app-layout>
    <!-- Judul Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-700 mb-1">
                SDG 4 &amp; SDG 12
            </p>
            <h1 class="text-2xl font-bold text-sky-900">Dampak Literasi</h1>
            <p class="text-sm text-slate-500 mt-1">
                Rekap manfaat ekonomi dan lingkungan dari setiap buku yang selesai disalurkan.
            </p>
        </div>

        <a href="{{ route('books.index') }}"
           class="inline-flex items-center justify-center bg-sky-900 hover:bg-sky-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition w-fit">
            Lihat Katalog Buku
        </a>
    </div>

    <!-- 3 Kartu Angka Dampak -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="text-sm text-slate-500 mb-2">Total Buku Tersalurkan</div>
            <div class="text-3xl font-bold text-sky-900">{{ $totalBooksDistributed }}</div>
            <p class="text-xs text-slate-400 mt-1">Dari {{ $totalHandovers }} transaksi serah terima selesai.</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="text-sm text-slate-500 mb-2">Estimasi Penghematan Biaya</div>
            <div class="text-3xl font-bold text-teal-700">
                Rp {{ number_format($totalCostSaved, 0, ',', '.') }}
            </div>
            <p class="text-xs text-slate-400 mt-1">Total nilai buku yang tidak perlu dibeli baru.</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="text-sm text-slate-500 mb-2">Kertas Terselamatkan</div>
            <div class="text-3xl font-bold text-amber-700">
                {{ number_format($totalPaperSavedKg, 2, ',', '.') }} kg
            </div>
            <p class="text-xs text-slate-400 mt-1">Setara {{ number_format($totalPaperSavedGrams, 0, ',', '.') }} gram kertas.</p>
        </div>
    </div>

    <!-- Penjelasan Rumus -->
    <div class="bg-gradient-to-r from-sky-50 to-teal-50 border border-sky-200 rounded-2xl p-5 mb-8 text-sm text-slate-700">
        <div class="font-bold text-sky-900 mb-1">Cara Hitung Dampak Otomatis</div>
        <p class="leading-relaxed">
            <strong>Hemat Biaya:</strong> estimasi harga buku baru &times; jumlah buku yang disalurkan.
            <strong>Kertas Terselamatkan:</strong> berat buku (gram) &times; jumlah buku &divide; 1.000 kg.
        </p>
    </div>

    <!-- Tabel Riwayat Buku Tersalurkan -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-bold text-sky-900">Riwayat Penyaluran Buku</h2>
        </div>

        @if ($recentHandovers->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">
                Belum ada transaksi serah terima yang selesai.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Buku</th>
                            <th class="px-6 py-3">Penerima</th>
                            <th class="px-6 py-3">Metode</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Hemat Biaya</th>
                            <th class="px-6 py-3">Kertas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentHandovers as $handover)
                            @php
                                $req = $handover->bookRequest;
                                $book = $req?->book;
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($book?->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}"
                                                 alt="{{ $book->title }}"
                                                 class="w-11 h-14 object-cover rounded-lg border border-slate-200 shrink-0">
                                        @else
                                            <div class="w-11 h-14 rounded-lg bg-sky-50 border border-sky-200 text-sky-700 flex items-center justify-center text-xs font-bold shrink-0">
                                                {{ strtoupper(mb_substr($book?->title ?? 'B', 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-semibold text-sky-900">{{ $book?->title ?? 'Buku dihapus' }}</div>
                                            <div class="text-xs text-slate-500">
                                                {{ $book?->author ?? '-' }} &middot; {{ $book?->category?->name ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-700">{{ $req?->requester?->name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-sky-50 text-sky-700">
                                        {{ $handover->method === 'ambil_langsung' ? 'Ambil Langsung' : 'Kirim' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $handover->completed_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-teal-700 whitespace-nowrap">
                                    Rp {{ number_format($handover->cost_saved, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                                    {{ number_format($handover->paper_saved_grams, 0, ',', '.') }} g
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-slate-100">
                {{ $recentHandovers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>