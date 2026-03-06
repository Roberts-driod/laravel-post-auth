<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostStatus extends Model
{
        protected $fillable = [
            ""
        ]

        public function posts(){
        return $this->hasMany(Post::class);
    }
}
