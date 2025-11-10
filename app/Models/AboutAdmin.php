<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Model untuk Hero Section
class AboutHero extends Model
{
    use HasFactory;

    protected $table = 'about_hero';

    protected $fillable = [
        'title',
        'description',
        'background_image'
    ];
}

// Model untuk Company Section
class AboutCompany extends Model
{
    use HasFactory;

    protected $table = 'about_company';

    protected $fillable = [
        'title',
        'description'
    ];
}

// Model untuk Services
class AboutService extends Model
{
    use HasFactory;

    protected $table = 'about_services';

    protected $fillable = [
        'title',
        'description',
        'icon',
        'color',
        'features',
        'order',
        'is_active'
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}

// Model untuk CTA Section
class AboutCta extends Model
{
    use HasFactory;

    protected $table = 'about_cta';

    protected $fillable = [
        'title',
        'description',
        'button_text',
        'button_link'
    ];
}