<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'phone_number',
        'message',
        'status',
        'sent_at'
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
