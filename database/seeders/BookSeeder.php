<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ambil ID Kategori yang sudah ada (Pastikan CategoriesSeeder sudah jalan)
        // Kita butuh ID valid agar tidak error Foreign Key
        $catIds = DB::table('categories')->pluck('id')->toArray();

        // Jika kategori kosong, hentikan seeder agar tidak error
        if (empty($catIds)) {
            $this->command->info('Tabel categories kosong. Jalankan CategoriesSeeder terlebih dahulu!');
            return;
        }

        // Helper function untuk mengambil ID kategori secara acak
        $getRandomCat = function () use ($catIds) {
            return $catIds[array_rand($catIds)];
        };

        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'category_id' => $getRandomCat(), // Pilih kategori acak atau sesuaikan ID manual
                'isbn' => '978-979-3062-79-2',
                'publish_date' => '2005-01-01',
                'available_copies' => 10,
                'cover' => 'https://upload.wikimedia.org/wikipedia/id/8/8e/Laskar_pelangi_sampul.jpg', // URL Dummy
                'publisher' => 'Bentang Pustaka',
                'sinopsis' => 'Kisah perjuangan sepuluh anak Belitong yang bersekolah di sebuah pondok sekolah dasar Muhammadiyah yang hampir rubuh.',
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category_id' => $getRandomCat(),
                'isbn' => '978-602-06-3317-6',
                'publish_date' => '2019-09-15',
                'available_copies' => 15,
                'cover' => 'https://m.media-amazon.com/images/I/91bYsX41DVL._AC_UF1000,1000_QL80_.jpg',
                'publisher' => 'Gramedia Pustaka Utama',
                'sinopsis' => 'Perubahan kecil yang memberikan hasil luar biasa. Cara mudah dan terbukti untuk membentuk kebiasaan baik dan menghilangkan kebiasaan buruk.',
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'category_id' => $getRandomCat(),
                'isbn' => '978-979-97312-3-4',
                'publish_date' => '1980-08-25',
                'available_copies' => 5,
                'cover' => 'https://upload.wikimedia.org/wikipedia/id/4/44/Bumi_Manusia_sampul.jpg',
                'publisher' => 'Hasta Mitra',
                'sinopsis' => 'Roman tetralogi Buru yang mengambil latar belakang sejarah awal kebangkitan nasional Indonesia.',
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'category_id' => $getRandomCat(),
                'isbn' => '978-602-412-518-9',
                'publish_date' => '2018-11-26',
                'available_copies' => 20,
                'cover' => 'https://cdn.gramedia.com/uploads/items/9786024125189_Filosofi-Teras.jpg',
                'publisher' => 'Kompas',
                'sinopsis' => 'Filsafat Yunani-Romawi Kuno untuk mental tangguh masa kini. Menjelaskan Stoisisme dengan bahasa yang ringan.',
            ],
            [
                'title' => 'Laut Bercerita',
                'author' => 'Leila S. Chudori',
                'category_id' => $getRandomCat(),
                'isbn' => '978-602-424-694-5',
                'publish_date' => '2017-10-01',
                'available_copies' => 8,
                'cover' => 'https://cdn.gramedia.com/uploads/items/9786024246945_Laut-Bercerita.jpg',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'sinopsis' => 'Novel yang berkisah tentang keluarga yang kehilangan, sekumpulan sahabat yang merasakan kekosongan di dada, dan cinta yang tak terucapkan.',
            ]
        ];

        // Loop data dan tambahkan timestamps
        foreach ($books as $key => $book) {
            $books[$key]['created_at'] = Carbon::now();
            $books[$key]['updated_at'] = Carbon::now();
        }

        DB::table('books')->insert($books);
    }
}
