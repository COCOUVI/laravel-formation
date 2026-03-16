<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
    protected $fillable = [
        "titre",
        "description",
        "photo_url",
        "user_id"
    ];
}
