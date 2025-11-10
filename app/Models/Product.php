<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'features',
        'category',
        'image',
        'order',
        'is_active',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_image',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
        'order' => 0,
    ];

    // ======================================
    // BOOT METHOD - Auto Generate Slug
    // ======================================
    
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }

            $originalSlug = $product->slug;
            $count = 1;
            while (static::where('slug', $product->slug)->exists()) {
                $product->slug = $originalSlug . '-' . $count;
                $count++;
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name') &&
                ($product->getOriginal('slug') === Str::slug($product->getOriginal('name')) || empty($product->slug))) {

                $newSlug = Str::slug($product->name);

                if ($newSlug !== $product->slug) {
                    $originalSlug = $newSlug;
                    $count = 1;
                    while (static::where('slug', $newSlug)->where('id', '!=', $product->id)->exists()) {
                        $newSlug = $originalSlug . '-' . $count;
                        $count++;
                    }
                    $product->slug = $newSlug;
                }
            }
        });
    }

    // ======================================
    // SCOPES - Query Helpers
    // ======================================

    /**
     * Scope untuk hanya menampilkan produk aktif (untuk client)
     */
    public function scopeActive($query)
{
    return $query->where('is_active', true);
}

    /**
     * Scope untuk sorting berdasarkan order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Scope untuk produk terbaru
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // ======================================
    // ACCESSORS
    // ======================================

    public function getShortDescriptionAttribute()
    {
        return Str::limit(strip_tags($this->description), 150);
    }

    public function getImageUrlAttribute()
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('assets/img/default-product.jpg');
    }

    public function getMetaImageUrlAttribute()
    {
        return $this->meta_image
            ? asset('storage/' . $this->meta_image)
            : $this->image_url;
    }

    // ======================================
    // HELPER METHODS
    // ======================================

    public function hasFeatures()
    {
        return !empty($this->features) && is_array($this->features);
    }

    public function getFeaturedFeatures($limit = 3)
    {
        return $this->hasFeatures() ? array_slice($this->features, 0, $limit) : [];
    }

    public function getRemainingFeaturesCount($limit = 3)
    {
        return $this->hasFeatures() ? max(0, count($this->features) - $limit) : 0;
    }

    public function getSeoTitle()
    {
        return $this->meta_title ?? $this->name;
    }

    public function getSeoDescription()
    {
        return $this->meta_description ?? $this->short_description;
    }
}