<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\UserFollowed;
use Illuminate\Container\Attributes\Auth as AttributesAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class FollowController extends Controller
{
public function follow($id)
{
    $user=User::where('id',$id)->firstOrFail();
    $follower = Auth::user();


    if (!$user || !$user->id) {
       
        return redirect()->back();
    }

    if ($follower->id === $user->id) {
        return redirect()->back();
    }

    if (!$follower->followings()->where('users.id', $user->id)->exists()) {
       
        $follower->followings()->attach($user->id);
        $follower->notify(new UserFollowed(Auth::user()->id));
    }

    return redirect()->back();
}

    public function unFollow($id){
       $user= User::where('id',$id)->firstOrFail();
        $follower=Auth::user();
        $follower->followings()->detach($user->id);

         return redirect()->back();
    }
    public function like( $id){
    $post=Post::where('id',$id)->firstOrFail();    
    $user=Auth::user();
   
    $post->likes()->attach($user->id);
     return redirect()->back();
    }
    public function unLike( $id){
        $post =Post::where('id',$id)->firstOrFail();
        $user=Auth::user();
        $post->likes()->detach($user->id);
        return redirect()->back();
    }
}
