<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class Content extends Controller
{
    public function home(){
        return view('content.content',["posts"=>Post::orderBy("created_at","desc")->paginate(5)])->with('success',"sigin to share ideas");
    }
}
