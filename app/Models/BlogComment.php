<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogComment extends Model
{
    protected $fillable = ['blog_id', 'user_id', 'content', 'is_approved'];

    protected $casts = ['is_approved' => 'boolean'];

    public function blog() { return $this->belongsTo(Blog::class); }
    public function user() { return $this->belongsTo(User::class); }
}
