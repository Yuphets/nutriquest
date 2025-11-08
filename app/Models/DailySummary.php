<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailySummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'summary_date',
        'calories_in',
        'calories_out',
        'steps'
    ];

    protected $casts = [
        'summary_date' => 'date',
        'calories_in' => 'decimal:2',
        'calories_out' => 'decimal:2',
        'net_calories' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
