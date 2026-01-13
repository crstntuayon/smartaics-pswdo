<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address',
        'birthdate',
        'valid_id'
    ];

    // Beneficiary belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Beneficiary has many Applications
    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
