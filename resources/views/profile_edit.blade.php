 @extends('base.home')
 @section('middle')
 @can('update',$user)
     
 
 <div class="col-6">
    <form enctype="multipart/form-data" action={{route('users.update',$user->id)}} method="post">
    @csrf
    @method('PUT')
                <div class="card">
                    <div class="px-3 pt-4 pb-2">
                        <div class="d-flex align-items-center justify-content-between">
  
                            <div class="d-flex align-items-center">
                              
                                <img style="width:150px" class="me-3 avatar-sm rounded-circle"
                                    src={{$user->getUrlImage()}}   alt="Mario Avatar">
                              
                            
                                <div>
                                    <label for="name" class="text-dark">Name:</label><br>
                                 <input  value={{$user->name}}  type="text" name="name" id="name" class="form-control">
                                    <span class="fs-6 text-muted">{{$user->email}}</span>
                                   
                                </div>
                            </div>
                        </div>
                        <label for="image" class="text-dark">image:</label><br>
                        <input type= "file" name="image" id="image" class="form-control">

                        <div class="px-2 mt-4">
                            <label for="bio" class="text-dark">bio:</label><br>
                        <input  value="{{$user->bio ?? ' ' }} " type="text" name="bio" id="bio" class="form-control">
                            <div class="d-flex justify-content-start">
                                <a href="#" class="fw-light nav-link fs-6 me-3"> <span class="fas fa-user me-1">
                                    </span> 120 Followers </a>
                                <a href="#" class="fw-light nav-link fs-6 me-3"> <span class="fas fa-brain me-1">
                                    </span> {{$user->posts()->count()}}</a>
                                <a href="#" class="fw-light nav-link fs-6"> <span class="fas fa-comment me-1">
                                    </span> {{$user->comments()->count()}} </a>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary btn-sm"> update </button>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
 </div>
@endcan
@endsection
              