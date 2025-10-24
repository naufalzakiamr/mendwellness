<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaticPageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_key', 'title', 'meta_description', 'hero_title',
        'hero_subtitle', 'hero_image', 'content_sections',
        'seo_keywords', 'is_active'
    ];

    protected $casts = [
        'content_sections' => 'array',
        'is_active' => 'boolean'
    ];

    // Static methods for each page type
    public static function getHomeContent()
    {
        return self::where('page_key', 'home')->first();
    }

    public static function getAboutContent()
    {
        return self::where('page_key', 'about')->first();
    }

    public static function getServicesContent()
    {
        return self::where('page_key', 'services')->first();
    }

    public static function getClinicContent()
    {
        return self::where('page_key', 'clinic')->first();
    }

    public static function getContactContent()
    {
        return self::where('page_key', 'contact')->first();
    }

    public static function getByPageKey($pageKey)
    {
        return self::where('page_key', $pageKey)->first();
    }
}
