<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NavigationItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $navigationItems = [
            [
                'title' => 'Beranda',
                'url' => '/',
                'type' => 'static',
                'static_page_key' => 'home',
                'is_visible' => true,
                'sort_order' => 1,
                'icon' => 'bi-house'
            ],
            [
                'title' => 'Tentang',
                'url' => '/tentang',
                'type' => 'static',
                'static_page_key' => 'about',
                'is_visible' => true,
                'sort_order' => 2,
                'icon' => 'bi-info-circle'
            ],
            [
                'title' => 'Layanan',
                'url' => '/layanan',
                'type' => 'static',
                'static_page_key' => 'services',
                'is_visible' => true,
                'sort_order' => 3,
                'icon' => 'bi-heart-pulse'
            ],
            [
                'title' => 'Klinik Kami',
                'url' => '/klinik-kami',
                'type' => 'static',
                'static_page_key' => 'clinic',
                'is_visible' => true,
                'sort_order' => 4,
                'icon' => 'bi-building'
            ],
            [
                'title' => 'Kontak',
                'url' => '/kontak',
                'type' => 'static',
                'static_page_key' => 'contact',
                'is_visible' => true,
                'sort_order' => 5,
                'icon' => 'bi-telephone'
            ]
        ];

        foreach ($navigationItems as $item) {
            \DB::table('navigation_items')->insert(array_merge($item, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }
    }
}
