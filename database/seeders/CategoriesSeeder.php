<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar kategori buku untuk perpustakaan
        $categories = [
            'Novel & Sastra',
            'Sains & Teknologi',
            'Sejarah & Budaya',
            'Bisnis & Ekonomi',
            'Pengembangan Diri',
            'Komik & Grafis',
            'Agama & Filsafat',
            'Pendidikan & Referensi',
            'Biografi',
            'Anak-anak',
            'Kesehatan & Kebugaran',
            'Seni & Desain'
        ];

        $data = [];
        $now = now();

        foreach ($categories as $cat) {
            $data[] = [
                'category_name' => $cat, // Sesuai dengan migration Anda
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Masukkan semua data sekaligus (Bulk Insert)
        DB::table('categories')->insert($data);
    }
}
