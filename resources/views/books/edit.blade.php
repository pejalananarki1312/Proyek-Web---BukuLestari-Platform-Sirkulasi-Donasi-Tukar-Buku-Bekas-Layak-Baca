<x-app-layout>
    <div class="max-w-2xl">
        <a href="{{ route('books.index') }}" class="text-sm text-sky-700 hover:underline">&larr; Kembali ke Katalog</a>
        <h1 class="text-2xl font-bold text-sky-900 mt-2 mb-6">Edit Buku</h1>

        <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data"
              class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}" required
                       class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Penulis</label>
                    <input type="text" name="author" value="{{ old('author', $book->author) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                    @error('author') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <select name="book_category_id" required
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('book_category_id', $book->book_category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kondisi Buku</label>
                    <select name="condition" class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                        <option value="sangat_baik" {{ old('condition', $book->condition) === 'sangat_baik' ? 'selected' : '' }}>Sangat Baik</option>
                        <option value="baik" {{ old('condition', $book->condition) === 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="cukup" {{ old('condition', $book->condition) === 'cukup' ? 'selected' : '' }}>Cukup</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Berbagi</label>
                    <select name="type" class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                        <option value="donasi" {{ old('type', $book->type) === 'donasi' ? 'selected' : '' }}>Donasi</option>
                        <option value="tukar" {{ old('type', $book->type) === 'tukar' ? 'selected' : '' }}>Tukar</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $book->stock) }}" min="0" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Harga (Rp)</label>
                    <input type="number" name="estimated_price" value="{{ old('estimated_price', $book->estimated_price) }}" min="0" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Berat (gram)</label>
                    <input type="number" name="weight_grams" value="{{ old('weight_grams', $book->weight_grams) }}" min="1" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ganti Foto Sampul (kosongkan jika tidak diubah)</label>
                <input type="file" name="cover_image" accept="image/*"
                       class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-sky-50 file:text-sky-700 file:font-semibold hover:file:bg-sky-100">
                @error('cover_image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-600 focus:ring-sky-600">{{ old('description', $book->description) }}</textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="bg-sky-900 hover:bg-sky-800 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>