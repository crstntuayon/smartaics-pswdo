<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationStatusLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'status',
        'changed_by',
        'changed_at'
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

