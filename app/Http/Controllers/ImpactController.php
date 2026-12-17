<?php

namespace App\Http\Controllers;

use App\Models\Handover;

class ImpactController extends Controller
{
    // Menampilkan ringkasan dampak literasi & lingkungan dari serah terima selesai
    public function index()
    {
        $totalHandovers = Handover::count();
        $totalBooksDistributed = Handover::with('bookRequest')
            ->get()
            ->sum(fn ($handover) => $handover->bookRequest?->quantity ?? 0);
        $totalCostSaved = Handover::sum('cost_saved');
        $totalPaperSavedGrams = Handover::sum('paper_saved_grams');
        $totalPaperSavedKg = $totalPaperSavedGrams / 1000;

        // Ambil riwayat serah terima terbaru lengkap dengan buku & penerimanya
        $recentHandovers = Handover::with(['bookRequest.book.category', 'bookRequest.requester'])
            ->latest('completed_at')
            ->paginate(10);

        return view('impact.index', compact(
            'totalHandovers',
            'totalBooksDistributed',
            'totalCostSaved',
            'totalPaperSavedGrams',
            'totalPaperSavedKg',
            'recentHandovers'
        ));
    }
}