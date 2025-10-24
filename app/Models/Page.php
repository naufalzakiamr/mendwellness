<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'content_sections',
        'meta_description',
        'hero_image',
        'is_active',
        'show_in_navigation',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_in_navigation' => 'boolean',
        'content_sections' => 'array',
    ];

    /**
     * Generate slug from title
     */
    public static function generateSlug($title)
    {
        $slug = Str::slug($title);
        $count = static::where('slug', 'LIKE', "{$slug}%")->count();
        
        return $count ? "{$slug}-{$count}" : $slug;
    }

    /**
     * Get active pages for navigation
     */
    public static function getActivePages()
    {
        try {
            return static::where('is_active', true)
                        ->where('show_in_navigation', true)
                        ->orderBy('sort_order', 'asc')
                        ->orderBy('created_at', 'asc')
                        ->get();
        } catch (\Exception $e) {
            // Return empty collection if table doesn't exist yet
            return collect([]);
        }
    }

    /**
     * Get all menu items (static + dynamic) in correct order
     */
    public static function getAllMenuItems()
    {
        try {
            // Menu statis dengan posisi default
            $staticMenus = collect([
                (object)['title' => 'Home', 'url' => '/', 'sort_order' => 0, 'type' => 'static', 'active_class' => 'beranda-active'],
                (object)['title' => 'Reservasi', 'url' => '/reservasi', 'sort_order' => 1, 'type' => 'static', 'active_class' => 'reservasi-active'],
                (object)['title' => 'Tentang & Layanan', 'url' => '/tentang', 'sort_order' => 2, 'type' => 'static', 'active_class' => 'tentang-active'],
                (object)['title' => 'Edukasi & Tips', 'url' => '/klinik-kami', 'sort_order' => 3, 'type' => 'static', 'active_class' => 'klinik-active'],
                (object)['title' => 'Kontak', 'url' => '/kontak', 'sort_order' => 4, 'type' => 'static', 'active_class' => 'kontak-active'],
            ]);
            
            // Menu dinamis dari database
            $dynamicPages = static::getActivePages();
            $dynamicMenus = $dynamicPages->map(function($page) {
                return (object)[
                    'title' => $page->title,
                    'url' => '/pages/' . $page->slug,
                    'sort_order' => $page->sort_order,
                    'type' => 'dynamic',
                    'page_id' => $page->id,
                    'active_class' => null
                ];
            });
            
            // Gabungkan dan urutkan
            return $staticMenus->concat($dynamicMenus)->sortBy('sort_order')->values();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    /**
     * Get page by slug
     */
    public static function findBySlug($slug)
    {
        return static::where('slug', $slug)->where('is_active', true)->first();
    }
}