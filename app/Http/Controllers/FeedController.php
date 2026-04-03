<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;

use function Laravel\Prompts\search;

class FeedController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $post = Post::when(request()->has('search'), function($post){
          $post->search(request('search'));}, function ($post) {
            $post->whereIn('user_id', Auth::user()->followings()->pluck('followee_id'));
        })->latest()->paginate(5);

   
        
        return view('feed', ["posts" => $post]);
    }
}  
