<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $fillable = [
        'service_name',
        'price',
        'duration',
        'description',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointments::class, 'service_id');
    }
}
