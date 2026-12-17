<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // Menampilkan daftar semua buku (plus fitur filter kategori & cari judul)
    public function index(Request $request)
    {
        $categories = BookCategory::orderBy('name')->get();

        $query = Book::with(['category', 'user'])->latest();

        if ($request->filled('category')) {
            $query->where('book_category_id', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $books = $query->paginate(9)->withQueryString();

        return view('books.index', compact('books', 'categories'));
    }

    // Menampilkan form tambah buku baru
    public function create()
    {
        $categories = BookCategory::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    // Menyimpan buku baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'book_category_id' => 'required|exists:book_categories,id',
            'condition' => 'required|in:sangat_baik,baik,cukup',
            'type' => 'required|in:donasi,tukar',
            'stock' => 'required|integer|min:0',
            'estimated_price' => 'required|integer|min:0',
            'weight_grams' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = $validated['stock'] > 0 ? 'tersedia' : 'habis';

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan ke katalog.');
    }

    // Menampilkan form edit buku (hanya pemilik buku atau admin)
    public function edit(Book $book)
    {
        if ($book->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak punya izin mengedit buku ini.');
        }

        $categories = BookCategory::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    // Menyimpan perubahan data buku
    public function update(Request $request, Book $book)
    {
        if ($book->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak punya izin mengubah buku ini.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'book_category_id' => 'required|exists:book_categories,id',
            'condition' => 'required|in:sangat_baik,baik,cukup',
            'type' => 'required|in:donasi,tukar',
            'stock' => 'required|integer|min:0',
            'estimated_price' => 'required|integer|min:0',
            'weight_grams' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('cover_image')) {
            // Hapus sampul lama jika ada
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $validated['status'] = $validated['stock'] > 0 ? 'tersedia' : 'habis';

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    // Menghapus buku beserta file sampulnya
    public function destroy(Book $book)
    {
        if ($book->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak punya izin menghapus buku ini.');
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus dari katalog.');
    }
}