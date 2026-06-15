<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    // Permitimos la asignación masiva del campo name
    protected $fillable = ['name'];

    public function perfumes()
    {
        return $this->hasMany(Perfume::class);
    }
}