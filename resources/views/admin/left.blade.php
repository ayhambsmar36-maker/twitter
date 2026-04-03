<div class="col-3">
                <div class="card overflow-hidden">
                    <div class="card-body pt-3">
                        <ul class="nav nav-link-secondary flex-column fw-bold gap-2">
                            <li class="nav-item">
                                <a class="nav-link {{Route::is('admin.controlPanel') ? "bg-primary text-white rounded": " "}}" href={{route('admin.controlPanel')}}>
                                    <span>ControlPanel</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <span>Users</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{Route::is('feed') ? "bg-primary text-white rounded ":" "}}" href={{Route('feed')}}>
                                    <span>Posts</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <span>Comments</span></a>
                            </li>
                         
                        </ul>
                    </div>
                    <div class="card-footer text-center py-2">
                        <a class="btn btn-link btn-sm" href={{route('setLang', 'ar')}}>arabic </a>
                        <a class="btn btn-link btn-sm" href={{route('setLang', 'en')}}>english </a>
                        
                    </div>
                </div>
            </div>