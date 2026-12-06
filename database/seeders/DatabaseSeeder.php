<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\HeroSlide;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Sinar',
            'email' => 'admin@sinargifari.com',
            'password' => bcrypt('password'),
            'phone' => '021-123456',
            'address' => 'Jakarta, Indonesia',
            'is_admin' => true,
        ]);

        // Create regular user
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'phone' => '081-123456',
            'address' => 'Jalan Merdeka No. 1, Jakarta',
            'is_admin' => false,
        ]);

        // Create categories
        $categories = [
            [
                'name' => 'Buku Paket',
                'slug' => 'buku-paket',
                'description' => 'Buku pelajaran lengkap dari tingkat SD hingga SMA/SMK',
            ],
            [
                'name' => 'Buku LKS',
                'slug' => 'buku-lks',
                'description' => 'Lembar Kerja Siswa untuk berbagai mata pelajaran',
            ],
            [
                'name' => 'Buku Raport',
                'slug' => 'buku-raport',
                'description' => 'Buku raport untuk mencatat nilai dan prestasi siswa',
            ],
            [
                'name' => 'Peralatan ATK',
                'slug' => 'peralatan-atk',
                'description' => 'Alat tulis kantor lengkap untuk kebutuhan sekolah dan kantor',
            ],
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Produk elektronik sederhana untuk mendukung belajar',
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create sample products
        $products = [
            [
                'category_id' => 1,
                'name' => 'Buku Paket SD Kelas 1-3',
                'slug' => 'buku-paket-sd-1-3',
                'description' => 'Paket lengkap buku pelajaran untuk SD kelas 1 sampai 3 yang mencakup semua mata pelajaran.',
                'price' => 150000,
                'stock' => 50,
            ],
            [
                'category_id' => 1,
                'name' => 'Buku Paket SMP Kelas 7',
                'slug' => 'buku-paket-smp-7',
                'description' => 'Buku pelajaran lengkap untuk SMP kelas 7 terbaru dan sesuai kurikulum.',
                'price' => 250000,
                'stock' => 30,
            ],
            [
                'category_id' => 1,
                'name' => 'Buku Paket SMA Kelas 10',
                'slug' => 'buku-paket-sma-10',
                'description' => 'Buku pelajaran SMA kelas 10 lengkap dengan latihan soal.',
                'price' => 300000,
                'stock' => 25,
            ],
            [
                'category_id' => 2,
                'name' => 'LKS Matematika SMP',
                'slug' => 'lks-matematika-smp',
                'description' => 'Lembar kerja siswa matematika untuk SMP dengan soal-soal berlatih lengkap.',
                'price' => 45000,
                'stock' => 100,
            ],
            [
                'category_id' => 2,
                'name' => 'LKS Bahasa Indonesia SMA',
                'slug' => 'lks-bahasa-indonesia-sma',
                'description' => 'LKS bahasa Indonesia untuk SMA dengan berbagai jenis latihan.',
                'price' => 50000,
                'stock' => 80,
            ],
            [
                'category_id' => 3,
                'name' => 'Buku Raport Sekolah Dasar',
                'slug' => 'raport-sd',
                'description' => 'Buku raport khusus untuk Sekolah Dasar dengan format standar nasional.',
                'price' => 35000,
                'stock' => 200,
            ],
            [
                'category_id' => 3,
                'name' => 'Buku Raport SMP',
                'slug' => 'raport-smp',
                'description' => 'Buku raport untuk SMP dengan kolom penilaian lengkap.',
                'price' => 40000,
                'stock' => 150,
            ],
            [
                'category_id' => 4,
                'name' => 'Paket Pensil 12 Warna',
                'slug' => 'pensil-12-warna',
                'description' => 'Pensil warna berkualitas tinggi dengan 12 pilihan warna yang cerah.',
                'price' => 25000,
                'stock' => 300,
            ],
            [
                'category_id' => 4,
                'name' => 'Buku Tulis 50 Lembar',
                'slug' => 'buku-tulis-50',
                'description' => 'Buku tulis berkualitas dengan 50 lembar halaman putih polos.',
                'price' => 8000,
                'stock' => 500,
            ],
            [
                'category_id' => 4,
                'name' => 'Tas Sekolah Ergonomis',
                'slug' => 'tas-sekolah-ergonomis',
                'description' => 'Tas sekolah ergonomis dengan kompartemen lengkap dan tali pinggang.',
                'price' => 125000,
                'stock' => 40,
            ],
            [
                'category_id' => 5,
                'name' => 'Kalkulator Ilmiah',
                'slug' => 'kalkulator-ilmiah',
                'description' => 'Kalkulator ilmiah dengan 240 fungsi untuk pelajaran matematika dan sains.',
                'price' => 75000,
                'stock' => 60,
            ],
            [
                'category_id' => 5,
                'name' => 'Lampu Meja Belajar LED',
                'slug' => 'lampu-meja-led',
                'description' => 'Lampu meja LED hemat energi dengan 3 tingkat kecerahan.',
                'price' => 95000,
                'stock' => 45,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        // Default hero slides for landing page
        $defaultSlides = [
            [
                'title' => 'Dapatkan Produk Terlengkap!',
                'subtitle' => '🎁 SPECIAL OFFER',
                'description' => 'Diskon hingga 50% untuk semua kategori produk pilihan.',
                'cta_label' => 'Belanja Sekarang',
                'cta_url' => url('/produk'),
                'position' => 0,
            ],
            [
                'title' => 'Lengkapi Kebutuhan ATK',
                'subtitle' => '📦 Ready Stock',
                'description' => 'Pensil, buku tulis, hingga perlengkapan kantor dengan harga spesial.',
                'cta_label' => 'Lihat ATK',
                'cta_url' => url('/kategori/peralatan-atk'),
                'position' => 1,
            ],
            [
                'title' => 'Elektronik Belajar Hemat',
                'subtitle' => '⚡ Teknologi untuk Belajar',
                'description' => 'Lampu belajar, kalkulator, hingga gadget pendukung aktivitas sekolah.',
                'cta_label' => 'Lihat Elektronik',
                'cta_url' => url('/kategori/elektronik'),
                'position' => 2,
            ],
        ];

        if (HeroSlide::count() === 0) {
            foreach ($defaultSlides as $slideData) {
                HeroSlide::create($slideData);
            }
        }

        $this->command->info('Database seeded successfully!');
    }
}

