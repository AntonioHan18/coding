<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\profile;

class admin extends Model
{

    use HasFactory;
    public function profile() {
        return $this->hasOne(profile::class);
    }

    public function post(){
        return $this->hasMany(Post::class);
    }
}
