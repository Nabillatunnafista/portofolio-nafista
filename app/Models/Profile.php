<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name', 'nickname', 'title', 'location',
        'email', 'instagram', 'github', 'photo', 'bio',
    ];

    protected $appends = ['photo_url'];

        public function getPhotoUrlAttribute()
        {
            if ($this->photo) {
                // Ini akan menghasilkan URL lengkap: http://192.168.1.8:8000/storage/images/xxx.jpg
                return asset('storage/' . $this->photo);
            }
            return null;
        }
}