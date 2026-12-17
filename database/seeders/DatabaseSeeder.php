<?php

namespace Database\Seeders;

use App\Models\BookCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun demo (aman dijalankan ulang karena pakai firstOrCreate)
        User::firstOrCreate(
            ['email' => 'admin@bukulestari.test'],
            [
                'name' => 'Admin BukuLestari',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'donatur@bukulestari.test'],
            [
                'name' => 'Raka Pratama',
                'role' => 'donatur',
                'password' => Hash::make('password123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'penerima@bukulestari.test'],
            [
                'name' => 'Nadia Putri',
                'role' => 'penerima',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Kategori buku (biar dropdown "+ Tambah Buku" tetap ada pilihannya)
        $categoriesData = [
            ['name' => 'Teknologi & Komputer', 'description' => 'Buku pemrograman, jaringan, dan basis data.'],
            ['name' => 'Pendidikan & Kuliah', 'description' => 'Buku diktat, metodologi, dan referensi akademik.'],
            ['name' => 'Fiksi & Sastra', 'description' => 'Novel, kumpulan cerpen, dan karya sastra Indonesia maupun terjemahan.'],
            ['name' => 'Buku Anak', 'description' => 'Cerita bergambar, dongeng, dan bacaan ramah anak.'],
            ['name' => 'Pengembangan Diri', 'description' => 'Buku kebiasaan baik, manajemen waktu, dan keterampilan hidup.'],
        ];

        foreach ($categoriesData as $item) {
            BookCategory::firstOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}