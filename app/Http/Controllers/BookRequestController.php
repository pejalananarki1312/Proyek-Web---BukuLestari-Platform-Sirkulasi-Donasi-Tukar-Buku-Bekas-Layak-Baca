<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Handover;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookRequestController extends Controller
{
    // Menampilkan daftar permintaan yang saya ajukan & permintaan masuk ke buku saya
    public function index()
    {
        $myRequests = BookRequest::with(['book.user', 'book.category', 'handover'])
            ->where('requester_id', Auth::id())
            ->latest()
            ->get();

        $incomingQuery = BookRequest::with(['book.category', 'book.user', 'requester', 'handover'])
            ->latest();

        // Admin bisa melihat semua permintaan masuk, user biasa hanya permintaan ke bukunya sendiri
        if (Auth::user()->role !== 'admin') {
            $incomingQuery->whereHas('book', function ($query) {
                $query->where('user_id', Auth::id());
            });
        }

        $incomingRequests = $incomingQuery->get();

        return view('requests.index', compact('myRequests', 'incomingRequests'));
    }

    // Mengajukan klaim donasi atau tukar buku
    public function store(Request $request, Book $book)
    {
        if ((int) $book->user_id === (int) Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa mengajukan permintaan untuk bukumu sendiri.');
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($book->stock < 1) {
            return back()->with('error', 'Maaf, stok buku ini sudah habis.');
        }

        if ($validated['quantity'] > $book->stock) {
            return back()->with('error', 'Jumlah yang diminta melebihi stok yang tersedia (' . $book->stock . ').');
        }

        $alreadyPending = BookRequest::where('book_id', $book->id)
            ->where('requester_id', Auth::id())
            ->where('status', 'menunggu')
            ->exists();

        if ($alreadyPending) {
            return back()->with('error', 'Kamu masih punya pengajuan yang menunggu untuk buku ini.');
        }

        BookRequest::create([
            'request_code' => 'REQ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'book_id' => $book->id,
            'requester_id' => Auth::id(),
            'quantity' => $validated['quantity'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'menunggu',
        ]);

        return redirect()->route('requests.index')->with('success', 'Permintaan berhasil dikirim dan menunggu persetujuan pemilik buku.');
    }

    // Menyetujui permintaan (stok berkurang otomatis dengan DB::transaction agar aman)
    public function approve(BookRequest $bookRequest)
    {
        $isOwner = (int) $bookRequest->book->user_id === (int) Auth::id();
        if (! $isOwner && Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak punya izin menyetujui permintaan ini.');
        }

        return DB::transaction(function () use ($bookRequest) {
            $lockedRequest = BookRequest::lockForUpdate()->findOrFail($bookRequest->id);

            if ($lockedRequest->status !== 'menunggu') {
                return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
            }

            $book = Book::lockForUpdate()->findOrFail($lockedRequest->book_id);

            if ($book->stock < $lockedRequest->quantity) {
                return back()->with('error', 'Stok buku tidak cukup untuk menyetujui permintaan ini.');
            }

            $book->stock -= $lockedRequest->quantity;
            $book->status = $book->stock > 0 ? 'tersedia' : 'habis';
            $book->save();

            $lockedRequest->update(['status' => 'disetujui']);

            return back()->with('success', 'Permintaan disetujui dan stok buku otomatis berkurang.');
        });
    }

    // Menolak permintaan
    public function reject(BookRequest $bookRequest)
    {
        $isOwner = (int) $bookRequest->book->user_id === (int) Auth::id();
        if (! $isOwner && Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak punya izin menolak permintaan ini.');
        }

        if ($bookRequest->status !== 'menunggu') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $bookRequest->update(['status' => 'ditolak']);

        return back()->with('success', 'Permintaan telah ditolak.');
    }

    // Menyelesaikan serah terima & otomatis menyimpan hitungan dampak ke tabel handovers
    public function complete(Request $request, BookRequest $bookRequest)
    {
        $isOwner = (int) $bookRequest->book->user_id === (int) Auth::id();
        $isRequester = (int) $bookRequest->requester_id === (int) Auth::id();

        if (! $isOwner && ! $isRequester && Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak punya izin menyelesaikan serah terima ini.');
        }

        $validated = $request->validate([
            'method' => 'required|in:ambil_langsung,kirim',
            'recipient_review' => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($bookRequest, $validated) {
            $lockedRequest = BookRequest::with('book')->lockForUpdate()->findOrFail($bookRequest->id);

            if ($lockedRequest->status !== 'disetujui') {
                return back()->with('error', 'Hanya permintaan berstatus disetujui yang bisa diselesaikan.');
            }

            if ($lockedRequest->handover()->exists()) {
                return back()->with('error', 'Bukti serah terima sudah pernah dicatat.');
            }

            $book = $lockedRequest->book;

            Handover::create([
                'book_request_id' => $lockedRequest->id,
                'method' => $validated['method'],
                'completed_at' => now()->toDateString(),
                'cost_saved' => $book->estimated_price * $lockedRequest->quantity,
                'paper_saved_grams' => $book->weight_grams * $lockedRequest->quantity,
                'recipient_review' => $validated['recipient_review'] ?? null,
            ]);

            $lockedRequest->update(['status' => 'selesai']);

            return back()->with('success', 'Serah terima selesai! Angka penghematan & kertas terselamatkan otomatis bertambah di halaman Dampak Literasi.');
        });
    }
}