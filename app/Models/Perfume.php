<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perfume extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'brand_id',
        'olfactory_category_id'
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(OlfactoryCategory::class, 'olfactory_category_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // --- ACCESSORS ---
    public function getAvgDurationAttribute(): string
    {
        $avg = $this->reviews()->avg('duration');
        return $avg ? number_format($avg, 1) : 'N/A';
    }

    public function getAvgProjectionAttribute(): string
    {
        $avg = $this->reviews()->avg('projection_value');
        if (!$avg) return 'N/A';
        if ($avg < 1.5) return 'leve';
        if ($avg < 2.5) return 'moderado';
        return 'intenso';
    }

    public function getRatingAttribute(): string
    {
        $avg = $this->reviews()->avg('rating');
        return $avg ? number_format($avg, 1) : 'N/A';
    }

    public function getTotalReviewsAttribute(): int
    {
        return $this->reviews()->count();
    }
}