<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserChapter extends Model
{
    public $timestamps = false;

    protected $fillable = [
        "manhwa_id",
        "user_id",
        "chapter_number",
    ];
}
