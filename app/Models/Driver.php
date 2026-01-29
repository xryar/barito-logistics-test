<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $table = 'driver';

    protected $fillable = [
        'name',
        'license_number',
        'exp_sim',
        'experience_year'
    ];

    public $timestamps = false;
}
