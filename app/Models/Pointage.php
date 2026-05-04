<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pointage extends Model
{
    const TYPE_ARRIVEE = 'arrivee';
    const TYPE_DEPART = 'depart';

    protected $fillable = [
        'employee_id',
        'type',
        'timestamp',
        'date',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'date' => 'date',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}