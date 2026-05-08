<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointments extends Model
{
    protected $fillable = [
        'customer_name',
        'email',
        'contact_number',
        'service_id',
        'appointment_time',
        'service_price',
    ];

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }

    public function payment()
    {
        return $this->hasOne(Payments::class, 'appointment_id');
    }
}