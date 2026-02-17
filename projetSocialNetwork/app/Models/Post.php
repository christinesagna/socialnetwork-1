<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class Post extends Model
{
    protected $fillable=['user_id', 'content'];

    Public function author(){
        return $this->belongsTo(User::class);
    }

    public function Likes(){
        return $this-> HasMany(Like::class);
    }

      public function Comments(){
        return $this-> HasMany(Comment::class);
    }

      public function parent_post(){
        return $this-> belongTo(post::class, 'parent_id');
    }
protected function createdAt():Attribute{
    return Attribute::make(
        get :fn($value)=>Carbon::parse($value)->diffForHumans()
);
}
}