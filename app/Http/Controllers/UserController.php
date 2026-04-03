<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store()
    {
      
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user=User::where("id",$id)->firstOrFail();

        
        return view('profile',['user'=>$user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)

    {
        //  Gate::authorize('profile.edit',$user);
      
        return view('profile_edit',['user'=>$user]);
    
       
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request,User $user)
    {
        
        Gate::authorize('update',$user);
         $validated= $request->validated();
        if($request->has('image')){
              Storage::disk('public')->delete($user->UrlPhoto ?? "");
            $user->UrlPhoto= request()->file('image')->store('profile','public')  ;
            $user->save();
        }
         $user->update(['name'=>$validated['name'],'bio'=>$validated['bio']]);
      
         return redirect()->route('users.show',["user"=>$user])->with('success','profile information update');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
