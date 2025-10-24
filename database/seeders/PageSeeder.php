<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $pages = [
            [
                'title' => 'Dokter Kami',
                'slug' => 'dokter-kami',
                'content' => '<h2>Tim Dokter Berpengalaman</h2>
<p>Mend Wellness Clinic memiliki tim dokter profesional dan berpengalaman yang siap melayani Anda dengan sepenuh hati.</p>
<h3>Dokter Spesialis</h3>
<p>Lebih dari 50 dokter spesialis dengan pengalaman internasional dan sertifikasi terkini yang siap memberikan pelayanan medis terbaik.</p>
<h3>Dokter Umum</h3>
<p>Tim dokter umum yang handal untuk pelayanan kesehatan dasar dan konsultasi medis sehari-hari.</p>
<h3>Komitmen Kami</h3>
<ul>
<li>Pelayanan medis berkualitas tinggi dengan standar internasional</li>
<li>Pendekatan holistik terhadap kesehatan pasien</li>
<li>Komunikasi yang baik dan empati dengan pasien</li>
<li>Pengembangan diri berkelanjutan melalui pelatihan dan sertifikasi</li>
</ul>
<p><strong>Untuk konsultasi dan reservasi, hubungi kami di nomor yang tersedia atau kunjungi langsung klinik kami.</strong></p>',
                'meta_description' => 'Tim dokter berpengalaman di Mend Wellness Clinic siap memberikan pelayanan kesehatan terbaik untuk Anda.',
                'is_active' => true,
                'show_in_navigation' => true,
                'sort_order' => 1
            ],
            [
                'title' => 'Fasilitas',
                'slug' => 'fasilitas',
                'content' => '<h2>Fasilitas Modern dan Lengkap</h2>
<p>Mend Wellness Clinic dilengkapi dengan fasilitas medis modern dan teknologi terkini untuk memberikan pelayanan kesehatan terbaik.</p>
<h3>Peralatan Medis</h3>
<ul>
<li>MRI (Magnetic Resonance Imaging)</li>
<li>CT-Scan</li>
<li>USG 4D</li>
<li>Laboratorium lengkap</li>
<li>Radiologi digital</li>
</ul>
<h3>Ruang Perawatan</h3>
<ul>
<li>Ruang rawat inap VIP dan kelas 1</li>
<li>Ruang operasi steril dengan standar internasional</li>
<li>ICU dengan monitoring 24 jam</li>
<li>Ruang emergency yang siap 24/7</li>
</ul>
<p><strong>Semua fasilitas kami dikelola dengan standar kebersihan dan keamanan tertinggi.</strong></p>',
                'meta_description' => 'Fasilitas medis modern dan lengkap di Mend Wellness Clinic untuk pelayanan kesehatan terbaik.',
                'is_active' => true,
                'show_in_navigation' => true,
                'sort_order' => 6
            ]
        ];

        foreach ($pages as $pageData) {
            Page::create($pageData);
        }
    }
}