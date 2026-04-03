<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'UrlPhoto',
         'is_admin',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    // cast the value of variable to another value 
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin'=>'boolean',
        ];
    }
    public function posts(){
        return $this->hasMany(Post::class);
    }
    public function comments(){
        return $this->hasMany(Comment::class); 
    }
    public function getUrlImage(){
        if($this->UrlPhoto){
            return url('/storage/'. $this->UrlPhoto);
        }
        return "https://api.dicebear.com/6.x/fun-emoji/svg?seed={{$this->name}}";
    }
    // to give who follow user that login 
    // i give him the followee_id(Auth::user()->id) to give me list who followers
    // بتاخد اي دي المستخدم بتعطيك مين بتابعوه
    public function followers(){

        return $this->belongsToMany(User::class,'follower_user','followee_id','follower_id')->withTimestamps();

    }
    // to give user_id  and that giveme list of who follow 
    // بتاخد اي دي المستخدم بتعطيك مين هو بتابع
   public function followings()
    {
        return $this->belongsToMany(User::class, 'follower_user', 'follower_id', 'followee_id')->withTimestamps();
    }
    // mutator to set and get attribute that has an fixed change every time such email,hash password......
    // the name of function is important 
    public function setEmailAttribute($value){
          $this->attributes['email'] = strtolower($value);
    }
    public function getEmailAttribute($value){
        return strtoupper ($value);
    }
    public function follows($id){
      
        return $this->followings()->where('followee_id',$id)->exists(); 
    }

    public function likes(){
        return $this->belongsToMany(Post::class,'like_post');
    }
     public function doLike($id){
       $post=Post::where('id',$id)->firstOrFail();
       
       return $this->likes()->where('post_id',$post->id)->exists();
    }
}
