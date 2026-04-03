<?php

use App\Http\Controllers\adminControlPanelController;
use App\Http\Controllers\Content;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\setLang;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\login;
use App\Http\Middleware\is_user_admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

Route::get('/', [Content::class,'home'])->name('home')->middleware(setLang::class);
//login && register 
//authotiction
Route::post('/user/login/sumbit',[login::class,'authotication'])->name('login.sumbit');
Route::get('/user/login',[login::class,'show_login'])->name('login');
Route::get('/user/show/register',[login::class,'show_register'])->name('show_register');
Route::post('/user/register',[login::class,'store'])->name('register');
Route::post('/logout',[login::class,'logout'])->name('logout');
//profile of user
Route::resource('users',UserController::class)->middleware('auth');
//post
Route::resource('posts',PostController::class)->middleware('auth');
//follow && un follow
Route::post('/users/{id}/follow',[FollowController::class,'follow'])->name('users.follow');
Route::post('/users/{id}/unFollow',[FollowController::class,'unFollow'])->name('users.unFollow');
Route::post('/posts/{id}/like',[FollowController::class,'like'])->name('posts.like');
Route::post('/posts/{id}/unLike',[FollowController::class,'unLike'])->name('posts.unLike');
//feed post --invoke
Route::get('/feed',FeedController::class)->name('feed');
// admin && idea of middlewarege

Route::get('/admin',[adminControlPanelController::class,'index'])->name('admin')->middleware('admin');
Route::get('/notification',function(){
    return view('notification',["notifications"=>Auth::user()->notifications]);
})->name('notification');
Route::get('/lang/{lan}',function($lang){
            Session::put('local',$lang);
            return redirect()->back();

})->name('setLang');

Route::middleware(['admin','auth'])->prefix('admin')->as('admin.')->group(function(){
    Route::get('/controlPanel',function(){
          

        return view('admin.controlPanel');
    })->name('controlPanel');

}) ;