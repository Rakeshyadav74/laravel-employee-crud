<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registeration extends Model
{
    protected $fillable = [
        'name',
        'email',
        'sex',
        'phone',
        'address'
    ];
}
