@extends('base.home')
@section('middle')
    <div class="col-6">
        @auth
            <h4> {{ __('home.Share yours ideas ') }} </h4>
            <form method="post" action={{ route('posts.store') }}>
                @csrf
                <div class="row">
                    <div class="mb-3">
                        <textarea name="content" class="form-control" id="idea" rows="3"></textarea>
                    </div>
                    <div class="">
                        <button class="btn btn-dark"> {{ __("home.Share") }} </button>
                    </div>
                </div>
            </form>
        @endauth
        @guest
            <h4> login to Share yours ideas </h4>
        @endguest
        <hr>
        @forelse ($posts as $post)
            <div class="mt-3">
                <div class="card">
                    <div class="px-3 pt-4 pb-2">
                        @can('update',$post)
                        <div class="card-body text-end">
                            <button class="btn btn-warning me-2">
                                <i class="fas fa-edit me-1"></i> edit
                            </button>
                            <button class="btn btn-danger">
                                <i class="fas fa-times me-1"></i>
                            </button>
                        </div>
                        @endcan

                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">

                                <img style="width:50px" class="me-2 avatar-sm rounded-circle"
                                    src={{ $post->user->getUrlImage() }} alt="Mario Avatar">
                                <div>
                                    <h5 class="card-title mb-0"><a href={{ route('users.show', $post->user->id) }}>
                                            {{ $post->user->name }}
                                        </a></h5>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="fs-6 fw-light text-muted">
                            {{ $post->content }}
                        </p>
                        <div class="d-flex justify-content-between">
                            <div>
                                @auth


                                    @if (!Auth::user()->doLike($post->id) ?? false)
                                        <form method="post" action={{ route('posts.like', $post->id) }}>
                                            @csrf
                                            <button type="sumbit" class="fw-light nav-link fs-6"> <span
                                                    class="far fa-heart me-1">
                                                </span> {{ $post->likes_count }} </button>
                                        </form>
                                    @else
                                        <form method="post" action={{ route('posts.unLike', $post->id) }}>
                                            @csrf
                                            <button type="sumbit" class="fw-light nav-link fs-6"> <span
                                                    class="fas fa-heart me-1">
                                                </span> {{ $post->likes_count}} </button>
                                        </form>
                                    @endif
                                @endauth
                                @guest
                                    <form method="get" action={{ route('login') }}>
                                        @csrf
                                        <button type="sumbit" class="fw-light nav-link fs-6"> <span class="fas fa-heart me-1">
                                            </span> {{ $post->likes_count }} </button>
                                    </form>
                                @endguest
                            </div>
                            <div>
                                <span class="fs-6 fw-light text-muted"> <span class="fas fa-clock"> </span>
                                    {{ $post->created_at->diffForHumans() }} </span>
                            </div>
                        </div>
                        <div>
                            <div class="mb-3">
                                <textarea class="fs-6 form-control" rows="1"></textarea>
                            </div>
                            <div>
                                <button class="btn btn-primary btn-sm"> Post Comment </button>
                            </div>


                            <hr>
                            <div class="d-flex align-items-start">
                                <img style="width:35px" class="me-2 avatar-sm rounded-circle"
                                    src="https://api.dicebear.com/6.x/fun-emoji/svg?seed=Luigi" alt="Luigi Avatar">
                                <div class="w-100">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="">Luigi
                                        </h6>
                                        <small class="fs-6 fw-light text-muted"> 3 hour
                                            ago</small>
                                    </div>
                                    <p class="fs-6 mt-3 fw-light">
                                        and 1.10.33 of "de Finibus Bonorum et Malorum" (The Extremes of Good and
                                        Evil)
                                        by
                                        Cicero, written in 45 BC. This book is a treatise on the theory of ethics,
                                        very
                                        popular during the Renaissan
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty

            <h4> no records </h4>
        @endforelse
        <div> {{ $posts->withQueryString()->links() }}</div>
    </div>
@endsection
