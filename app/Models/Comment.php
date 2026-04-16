<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'author',
        'body',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class, 'diary_id');
    }
}
