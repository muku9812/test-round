<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    protected $fillable = [
        'comment',
        'postId',
        'userId',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class, 'postId');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }
}
