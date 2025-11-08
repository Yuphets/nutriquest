<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'goal_type',
        'target_value',
        'unit',
        'start_date',
        'end_date',
        'status',
        'achieved_at'
    ];

    protected $casts = [
        'target_value' => 'decimal:3',
        'start_date' => 'date',
        'end_date' => 'date',
        'achieved_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }
}
