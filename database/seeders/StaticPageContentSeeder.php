<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StaticPageContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $staticPages = [
            [
                'page_key' => 'home',
                'title' => 'Beranda - Mend Wellness Clinic',
                'meta_description' => 'Klinik kesehatan terpercaya dengan layanan medis berkualitas tinggi di Yogyakarta',
                'hero_title' => 'Selamat Datang di Mend Wellness Clinic',
                'hero_subtitle' => 'Kesehatan Anda adalah prioritas utama kami. Dapatkan pelayanan medis terbaik dengan teknologi modern dan tenaga ahli berpengalaman.',
                'content_sections' => json_encode([
                    [
                        'title' => 'Layanan Unggulan',
                        'description' => 'Kami menyediakan berbagai layanan kesehatan komprehensif untuk keluarga Anda.',
                        'image' => null
                    ],
                    [
                        'title' => 'Fasilitas Modern',
                        'description' => 'Dilengkapi dengan peralatan medis canggih dan ruangan yang nyaman.',
                        'image' => null
                    ]
                ]),
                'seo_keywords' => 'klinik, kesehatan, yogyakarta, pelayanan medis',
                'is_active' => true
            ],
            [
                'page_key' => 'about',
                'title' => 'Tentang Kami - Mend Wellness Clinic',
                'meta_description' => 'Mengenal lebih dekat Mend Wellness Clinic, visi misi, dan komitmen kami dalam pelayanan kesehatan',
                'hero_title' => 'Tentang Mend Wellness Clinic',
                'hero_subtitle' => 'Didirikan dengan komitmen memberikan pelayanan kesehatan terbaik untuk masyarakat.',
                'content_sections' => json_encode([
                    [
                        'title' => 'Visi Kami',
                        'description' => 'Menjadi klinik kesehatan terdepan yang memberikan pelayanan berkualitas tinggi dengan pendekatan holistik.',
                        'image' => null
                    ],
                    [
                        'title' => 'Misi Kami',
                        'description' => 'Memberikan pelayanan kesehatan yang komprehensif, terjangkau, dan mudah diakses oleh seluruh lapisan masyarakat.',
                        'image' => null
                    ]
                ]),
                'seo_keywords' => 'tentang, visi misi, sejarah klinik',
                'is_active' => true
            ],
            [
                'page_key' => 'services',
                'title' => 'Layanan - Mend Wellness Clinic',
                'meta_description' => 'Berbagai layanan kesehatan lengkap dari konsultasi umum hingga spesialis',
                'hero_title' => 'Layanan Kesehatan Kami',
                'hero_subtitle' => 'Dapatkan pelayanan kesehatan terlengkap dengan standar medis internasional.',
                'content_sections' => json_encode([
                    [
                        'title' => 'Konsultasi Dokter Umum',
                        'description' => 'Pemeriksaan kesehatan rutin dan penanganan penyakit umum.',
                        'image' => null
                    ],
                    [
                        'title' => 'Layanan Spesialis',
                        'description' => 'Konsultasi dengan dokter spesialis berpengalaman.',
                        'image' => null
                    ]
                ]),
                'seo_keywords' => 'layanan, konsultasi dokter, spesialis',
                'is_active' => true
            ],
            [
                'page_key' => 'clinic',
                'title' => 'Klinik Kami - Mend Wellness Clinic',
                'meta_description' => 'Fasilitas modern dan nyaman untuk kenyamanan pasien',
                'hero_title' => 'Fasilitas Klinik',
                'hero_subtitle' => 'Nikmati kenyamanan dan kemudahan dalam setiap kunjungan Anda.',
                'content_sections' => json_encode([
                    [
                        'title' => 'Ruang Tunggu Nyaman',
                        'description' => 'Area tunggu yang luas dan nyaman dengan fasilitas lengkap.',
                        'image' => null
                    ],
                    [
                        'title' => 'Peralatan Modern',
                        'description' => 'Dilengkapi dengan teknologi medis terkini untuk diagnosis yang akurat.',
                        'image' => null
                    ]
                ]),
                'seo_keywords' => 'fasilitas, ruangan, peralatan medis',
                'is_active' => true
            ],
            [
                'page_key' => 'contact',
                'title' => 'Kontak - Mend Wellness Clinic',
                'meta_description' => 'Hubungi kami untuk informasi lebih lanjut atau membuat janji temu',
                'hero_title' => 'Hubungi Kami',
                'hero_subtitle' => 'Kami siap melayani Anda. Hubungi kami untuk konsultasi atau membuat janji temu.',
                'content_sections' => json_encode([
                    [
                        'title' => 'Informasi Kontak',
                        'description' => 'Telepon: (+62) 897-6623-156\nEmail: kontak@mendwellnessclinic.com\nAlamat: Daerah Istimewa Yogyakarta, Kabupaten Sleman',
                        'image' => null
                    ],
                    [
                        'title' => 'Jam Operasional',
                        'description' => 'Senin - Jumat: 08:00 - 20:00\nSabtu: 08:00 - 16:00\nMinggu: 09:00 - 15:00',
                        'image' => null
                    ]
                ]),
                'seo_keywords' => 'kontak, alamat, telepon, jam buka',
                'is_active' => true
            ]
        ];

        foreach ($staticPages as $page) {
            \DB::table('static_page_contents')->insert(array_merge($page, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }
    }
}
