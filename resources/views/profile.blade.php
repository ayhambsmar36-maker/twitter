@extends('base.home')
@section('middle')

            <div class="col-6">
                <div class="card">
                    <div class="px-3 pt-4 pb-2">
                        <div class="d-flex align-items-center justify-content-between">
  
                            <div class="d-flex align-items-center">
                               
                                <img style="width:150px" class="me-3 avatar-sm rounded-circle"
                                    src={{$user->getUrlImage()}}   alt="Mario Avatar">
                               
                                    <h3 class="card-title mb-0"><a href="#"> {{$user->name}}
                                        </a></h3>
                                    <span class="fs-6 text-muted">{{$user->email}}</span>
                                    @can('update',$user)
                                  <a href={{route('users.edit',$user->id)}} class="btn btn-outline-primary btn-sm">
                                     <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                  @endcan
                                </div>
                            </div>
                        </div>
                        <div class="px-2 mt-4">
                            <h5 class="fs-5"> About : </h5>
                            <p class="fs-6 fw-light">
                                {{$user->bio}}
                            </p>
                            <div class="d-flex justify-content-start">
                                <a href="#" class="fw-light nav-link fs-6 me-3"> <span class="fas fa-user me-1">
                                    </span> {{$user->followers()->count()}} </a>
                                <a href="#" class="fw-light nav-link fs-6 me-3"> <span class="fas fa-brain me-1">
                                    </span> {{$user->posts()->count()}}</a>
                                <a href="#" class="fw-light nav-link fs-6"> <span class="fas fa-comment me-1">
                                    </span> {{$user->comments()->count()}} </a>
                            </div>
                            @if($user->id != Auth::user()->id)
                            @if(!Auth::user()->follows($user->id))
                            <div class="mt-3">
                                <form method="post" action={{route('users.follow',$user->id)}}>
                                    @csrf
                                <button type="submit" class="btn btn-primary btn-sm"> Follow </button>
                                </form>
                            </div>
                            @else
                            <div class="mt-3">
                                <form method="post" action={{route('users.unFollow',$user->id)}}>
                                    @csrf
                                <button type="submit" class="btn btn-primary btn-sm"> UnFollow </button>
                                </form>
                            </div>

                            @endif
                            @endif
                        </div>
                    </div>
                </div>
                
             
               
         
        @endsection
           


