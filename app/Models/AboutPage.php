<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'hero_title',
        'hero_description',
        'hero_image_main',
        'hero_image_sm1',
        'hero_image_sm2',
        'about_badge',
        'about_title',
        'about_description_1',
        'about_description_2',
        'about_image',
        'vision',
        'mission',
        'is_active'
    ];

    protected $casts = [
        'mission' => 'array',
        'is_active' => 'boolean'
    ];

    /**
     * Helper method untuk mendapatkan data default
     * Return sebagai object yang mirip dengan model
     */
    public static function getDefault()
    {
        $default = new self();

        $default->hero_title = "Ekspresikan\nKekuatan Ide\nAnda bersama\nGenZys";
        $default->hero_description = 'Didirikan dengan semangat generasi muda, GenZys hadir sebagai mitra terpercaya untuk solusi digital inovatif, strategi kreatif, dan teknologi bercampur yang membantu bisnis tumbuh dan berkembang.';
        $default->hero_image_main = null;
        $default->hero_image_sm1 = null;
        $default->hero_image_sm2 = null;

        $default->about_badge = 'TENTANG KAMI';
        $default->about_title = 'Kami Inovatif!';
        $default->about_description_1 = 'PT GenZys Digital Creative adalah perusahaan IT Solutions yang berfokus pada server infrastructure, software integration, dan pengembangan sistem digital.';
        $default->about_description_2 = 'Terinspirasi oleh semangat Generasi Z yang kreatif, adaptif, dan visioner, kami hadir membantu perusahaan, instansi, dan industri menghadapi tantangan transformasi digital dengan solusi yang inovatif, efisien, dan berkelanjutan.';
        $default->about_image = null;

        $default->vision = 'Menjadi mitra strategis generasi baru yang memimpin transformasi digital melalui solusi inovatif, efisien, dan berkelanjutan bagi perusahaan, instansi, dan industri.';
        $default->mission = [
            'Menghubungkan teknologi dengan manusia — memudahkan kreativitas, sistem, dan inovasi tanpa batas.',
            'Membangun solusi digital yang efisien — mulai dari analisis kebutuhan, perencanaan, implementasi, hingga dukungan berkelanjutan.',
            'Menyediakan solusi inovatif dan efisien untuk meningkatkan produktivitas serta pertumbuhan.'
        ];

        $default->is_active = true;

        return $default;
    }

    /**
     * Scope untuk mengambil hanya yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}