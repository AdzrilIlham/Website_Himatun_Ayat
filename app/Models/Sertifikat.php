<?php

namespace App\Models;

use App\Services\CloudinaryImageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sertifikat extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'nomor',
        'deskripsi',
        'badge_text',
        'badge_variant',
        'icon',
        'footer_text',
        'sertifikat_path',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'sertifikat_cloudinary' => 'array',
        'urutan' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'gambar_url',
    ];

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeUrut(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    public function getGambarUrlAttribute(): ?string
    {
        if (empty($this->sertifikat_path)) {
            return null;
        }

        if (str_starts_with($this->sertifikat_path, 'http://') || str_starts_with($this->sertifikat_path, 'https://')) {
            return $this->sertifikat_path;
        }

        if (str_starts_with($this->sertifikat_path, 'images/')) {
            return asset($this->sertifikat_path);
        }

        return app(CloudinaryImageService::class)->publicUrl($this->sertifikat_path);
    }
}
