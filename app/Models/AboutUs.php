<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $table = 'about_us';
    protected $fillable = ['title', 'description'];

    public function images()
    {
        return $this->hasMany(AboutUsImage::class, 'about_us_id');
    }
}
