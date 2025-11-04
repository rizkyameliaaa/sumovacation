<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    use HasFactory;

    protected $table = 'user_preference';

    protected $fillable = [
        'user_id',
        'preferred_activities',
        'preferred_time',
        'difficulty_level',
        'package_type',
        'budget_range',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
