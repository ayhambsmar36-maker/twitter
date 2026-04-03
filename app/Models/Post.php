<?php

namespace App\Models;

use GuzzleHttp\Psr7\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
   protected $fillable=[
        'content',
        'user_id'
    ];
   protected $with=[
        'user',

    ];
      protected $withCount=[
        'likes',
        
    ];
    
    public function comments(){
        return $this->hasMany(Comment::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function likes(){
        return $this->belongsToMany(User::class,'like_post');
    }
   public function scopeSearch( $query, $request){
        $query->where('content', 'like', '%' . $request . '%');
   }
}