<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BodyMetric extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'measured_at',
        'weight_kg',
        'body_fat_pct',
        'waist_cm',
        'bmi'
    ];

    protected $casts = [
        'measured_at' => 'date',
        'weight_kg' => 'decimal:2',
        'body_fat_pct' => 'decimal:2',
        'waist_cm' => 'decimal:2',
        'bmi' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
