<?php 


namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // RELATIONSHIPS

    // User belongs to Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // User has one Beneficiary profile (if role=beneficiary)
    public function beneficiary()
    {
        return $this->hasOne(Beneficiary::class);
    }

    // Boot method to auto-create Beneficiary profile
    protected static function booted()
    {
        static::created(function ($user) {
            if ($user->role->name === 'beneficiary') {
                $user->beneficiary()->create([
                    'address' => '',
                    'birthdate' => now(),
                    'valid_id' => '',
                ]);
            }
        });
    }
}
