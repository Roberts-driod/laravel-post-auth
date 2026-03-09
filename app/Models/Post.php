<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ["title" , "body",'status_id'];

    protected $attributes = [
        'status_id' => 1
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function comments(){
    return $this->hasMany(Comment::class);
}

        public function status(){
        return $this->belongsTo(PostStatus::class,  'status_id');
    }

        protected static function booted()
    {
        static::addGlobalScope('published', function ($builder) {
            $builder->where('is_published', true);
        });
    }
}
