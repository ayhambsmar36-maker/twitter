<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\support\facades\Auth;
use App\Models\User;
use App\Models\Post;
class login extends Controller
{
  

   
    public function store()
    {
       
        $validated=request()->validate([
            'email'=>'required|email',
            'password'=>'required|min:8|max:40|confirmed',
            'name'=>'required|min:4|max:20'

        ]);
        $validated['is_admin']=0;
      User::create($validated);
      return redirect()->route('login')->with('success','login');
      
    }
    public function   authotication(){
        $validated=request()->validate([
            'email'=>'required|email',
            'password'=>'required|min:8|max:40'
        ]);
      
        if(Auth::attempt($validated)){
            request()->session()->regenerate();
          
                //return view('content.content',["posts"=>Post::orderBy("created_at","desc")->paginate(5)])->with('success','welcome'.Auth::user()->name);
                return redirect()->route('home');
        }
        else{
                  return back()->withErrors(['email'=>'un valid email or password']);
        }


    }

   
    public function show_login()
    {

        return view('login')->with('success','login to share ideas');
        //
    }
    public function show_Register(){

        return view('register')->with('success','fill the records to register');
    }
    public function logout(Request $request){
        Auth::logout();
       $request->session()->invalidate();
       $request->session()->regenerateToken();
       
       return redirect()->route('login')->with('success','logout success');
    }
   
}
