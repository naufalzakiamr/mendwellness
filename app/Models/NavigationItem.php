<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NavigationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'url', 'type', 'page_id', 'static_page_key',
        'is_visible', 'sort_order', 'icon', 'target'
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'sort_order' => 'integer'
    ];

    // Relationships
    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    // Scopes
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // Methods
    public static function getNavigationMenu()
    {
        return self::visible()->ordered()->get();
    }

    public function isStatic()
    {
        return $this->type === 'static';
    }

    public function isDynamic()
    {
        return $this->type === 'dynamic';
    }

    public function isExternal()
    {
        return $this->type === 'external';
    }
}
