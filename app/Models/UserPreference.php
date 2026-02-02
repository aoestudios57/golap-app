<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'notifications',
        'sound_effects',
        'animations',
        'dark_mode',
    ];

    protected $casts = [
        'notifications' => 'boolean',
        'sound_effects' => 'boolean',
        'animations' => 'boolean',
        'dark_mode' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
