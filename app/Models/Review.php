<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'perfume_id',
        'rating',
        'comment',
        'duration',
        'projection',
        'projection_value'
    ];

    /**
     * Relación con el Usuario que creó la reseña
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function perfume()
    {
        return $this->belongsTo(Perfume::class);
    }
}