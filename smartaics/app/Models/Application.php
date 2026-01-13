<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'assistance_type_id',
        'amount_requested',
        'status',
        'remarks',
        'applied_at'
    ];

    // Relationships
    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function assistanceType()
    {
        return $this->belongsTo(AssistanceType::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(ApplicationStatusLog::class);
    }

    public function smsLogs()
    {
        return $this->hasMany(SmsLog::class);
    }
}

