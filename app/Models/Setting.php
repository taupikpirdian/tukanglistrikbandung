<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'facebook',
        'instagram',
        'twitter',
        'open_hours',
        'description'
    ];
}
