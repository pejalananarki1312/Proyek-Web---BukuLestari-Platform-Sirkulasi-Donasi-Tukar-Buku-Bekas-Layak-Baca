<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\BookRequest;
use App\Models\Handover;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 3 akun demo (aman kalau dijalankan ulang karena pakai firstOrCreate)
        User::firstOrCreate(
            ['email' => 'admin@bukulestari.test'],
            [
                'name' => 'Admin BukuLestari',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        $donatur = User::firstOrCreate(
            ['email' => 'donatur@bukulestari.test'],
            [
                'name' => 'Raka Pratama',
                'role' => 'donatur',
                'password' => Hash::make('password123'),
            ]
        );

        $penerima = User::firstOrCreate(
            ['email' => 'penerima@bukulestari.test'],
            [
                'name' => 'Nadia Putri',
                'role' => 'penerima',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Buat 5 kategori buku
        $categoriesData = [
            ['name' => 'Teknologi & Komputer', 'description' => 'Buku pemrograman, jaringan, dan basis data.'],
            ['name' => 'Pendidikan & Kuliah', 'description' => 'Buku diktat, metodologi, dan referensi akademik.'],
            ['name' => 'Fiksi & Sastra', 'description' => 'Novel, kumpulan cerpen, dan karya sastra Indonesia maupun terjemahan.'],
            ['name' => 'Buku Anak', 'description' => 'Cerita bergambar, dongeng, dan bacaan ramah anak.'],
            ['name' => 'Pengembangan Diri', 'description' => 'Buku kebiasaan baik, manajemen waktu, dan keterampilan hidup.'],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $slug = Str::slug($item['name']);
            $categories[$slug] = BookCategory::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ]
            );
        }

        // 3. Buat 8 data buku contoh
        $booksData = [
            [
                'category' => 'teknologi-komputer',
                'title' => 'Algoritma & Pemrograman Dasar',
                'author' => 'Rinaldi Munir',
                'condition' => 'baik',
                'type' => 'donasi',
                'stock' => 2,
                'estimated_price' => 110000,
                'weight_grams' => 450,
                'status' => 'tersedia',
                'description' => 'Kondisi halaman utuh dan bersih, cocok untuk mahasiswa semester awal.',
            ],
            [
                'category' => 'teknologi-komputer',
                'title' => 'Pengantar Basis Data Relasional',
                'author' => 'Fathansyah',
                'condition' => 'sangat_baik',
                'type' => 'tukar',
                'stock' => 1,
                'estimated_price' => 95000,
                'weight_grams' => 380,
                'status' => 'tersedia',
                'description' => 'Terbuka ditukar dengan buku pemrograman web atau novel sastra.',
            ],
            [
                'category' => 'pendidikan-kuliah',
                'title' => 'Metodologi Penelitian Terapan',
                'author' => 'Sugiyono',
                'condition' => 'baik',
                'type' => 'donasi',
                'stock' => 1,
                'estimated_price' => 105000,
                'weight_grams' => 500,
                'status' => 'tersedia',
                'description' => 'Sedikit stabilo di bab 2, selebihnya sangat rapi.',
            ],
            [
                'category' => 'fiksi-sastra',
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'condition' => 'baik',
                'type' => 'donasi',
                'stock' => 2,
                'estimated_price' => 89000,
                'weight_grams' => 350,
                'status' => 'tersedia',
                'description' => 'Novel inspiratif tentang pendidikan di Belitong.',
            ],
            [
                'category' => 'fiksi-sastra',
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'condition' => 'sangat_baik',
                'type' => 'tukar',
                'stock' => 1,
                'estimated_price' => 135000,
                'weight_grams' => 420,
                'status' => 'tersedia',
                'description' => 'Karya klasik tetralogi Buru, sampul masih mulus.',
            ],
            [
                'category' => 'buku-anak',
                'title' => 'Dongeng Nusantara Pilihan',
                'author' => 'Rina Kartika',
                'condition' => 'baik',
                'type' => 'donasi',
                'stock' => 3,
                'estimated_price' => 65000,
                'weight_grams' => 260,
                'status' => 'tersedia',
                'description' => 'Cocok untuk koleksi taman bacaan atau anak SD.',
            ],
            [
                'category' => 'buku-anak',
                'title' => 'Mengenal Ekosistem Laut Indonesia',
                'author' => 'Dwi Santoso',
                'condition' => 'cukup',
                'type' => 'donasi',
                'stock' => 0,
                'estimated_price' => 75000,
                'weight_grams' => 280,
                'status' => 'habis',
                'description' => 'Contoh buku stok kosong untuk uji validasi transaksi.',
            ],
            [
                'category' => 'pengembangan-diri',
                'title' => 'Seni Hidup Minimalis',
                'author' => 'Fumio Sasaki',
                'condition' => 'sangat_baik',
                'type' => 'donasi',
                'stock' => 1,
                'estimated_price' => 80000,
                'weight_grams' => 240,
                'status' => 'tersedia',
                'description' => 'Buku ringan tentang menyederhanakan barang dan kebiasaan.',
            ],
        ];

        foreach ($booksData as $item) {
            Book::firstOrCreate(
                [
                    'title' => $item['title'],
                    'user_id' => $donatur->id,
                ],
                [
                    'book_category_id' => $categories[$item['category']]->id,
                    'author' => $item['author'],
                    'condition' => $item['condition'],
                    'type' => $item['type'],
                    'stock' => $item['stock'],
                    'estimated_price' => $item['estimated_price'],
                    'weight_grams' => $item['weight_grams'],
                    'status' => $item['status'],
                    'description' => $item['description'],
                ]
            );
        }

        // 4. Buat 1 contoh transaksi selesai & bukti serah terima (dampak otomatis)
        $sampleBook = Book::where('title', 'Laskar Pelangi')->first();

        if ($sampleBook) {
            $request = BookRequest::firstOrCreate(
                ['request_code' => 'REQ-202612-001'],
                [
                    'book_id' => $sampleBook->id,
                    'requester_id' => $penerima->id,
                    'quantity' => 1,
                    'notes' => 'Untuk bahan bacaan di sudut baca kampus.',
                    'status' => 'selesai',
                ]
            );

            Handover::firstOrCreate(
                ['book_request_id' => $request->id],
                [
                    'method' => 'ambil_langsung',
                    'completed_at' => now()->toDateString(),
                    'cost_saved' => $sampleBook->estimated_price * $request->quantity,
                    'paper_saved_grams' => $sampleBook->weight_grams * $request->quantity,
                    'recipient_review' => 'Bukunya rapi dan sangat bermanfaat, terima kasih!',
                ]
            );
        }
    }
}