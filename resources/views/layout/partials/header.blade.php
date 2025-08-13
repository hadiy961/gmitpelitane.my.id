<header class="app-topbar">
    <div class="page-container topbar-menu">
        <div class="d-flex align-items-center gap-2">

            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="logo" >
                <span class="logo-light">
                    <span class="logo-lg"><img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo.png') }}" alt="logo" style="height:60px"></span>
                    <span class="logo-sm"><img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo-sm.png') }}" alt="small logo"></span>
                </span>

                <span class="logo-dark">
                    <span class="logo-lg"><img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo-dark.png') }}" style="height:60px"></span>
                    <span class="logo-sm"><img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo-sm.png') }}" alt="small logo"></span>
                </span>
            </a>

            <!-- Sidebar Menu Toggle Button -->
            <button class="sidenav-toggle-button btn btn-secondary btn-icon">
                <i class="ti ti-menu-deep fs-24"></i>
            </button>

            <!-- Horizontal Menu Toggle Button -->
            <button class="topnav-toggle-button" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                <i class="ti ti-menu-deep fs-22"></i>
            </button>


        </div>

        <div class="d-flex align-items-center gap-2">
            <!-- Notification Dropdown -->
            @include('layout.partials.notifications')

            <!-- User Dropdown -->
            @auth
            <div class="topbar-item">
                <div class="dropdown">
                    <a class="topbar-link btn btn-outline-primary dropdown-toggle drop-arrow-none" data-bs-toggle="dropdown" data-bs-offset="0,22" type="button" aria-haspopup="false" aria-expanded="false">
                        <img src="{{ Auth::user()->photo_url }}" width="24" class="rounded-circle me-lg-2 d-flex" alt="user-image">
                        <span class="d-lg-flex flex-column gap-1 d-none">
                            {{ Auth::user()->name }}
                        </span>
                        <i class="ti ti-chevron-down d-none d-lg-block align-middle ms-2"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Welcome {{ Auth::user()->name }}!</h6>
                        </div>

                        <!-- item-->
                        @if(Auth::user()->hasRole('admin'))
                        <a href="{{ url('/dashboard') }}" class="dropdown-item">
                            <i class="ti ti-home me-1 fs-17 align-middle"></i>
                            <span class="align-middle">Dashboard Admin</span>
                        </a>
                        @endif

                        <!-- item-->
                        <a href="{{ route('my-account.index') }}" class="dropdown-item">
                            <i class="ti ti-user-hexagon me-1 fs-17 align-middle"></i>
                            <span class="align-middle">My Account</span>
                        </a>

                        <!-- item-->
                        @if(Auth::user()->hasRole('jemaat') || Auth::user()->hasRole('admin'))
                        <a href="{{ route('publik.my-baptisan') }}" class="dropdown-item">
                            <i class="ti ti-droplets me-1 fs-17 align-middle"></i>
                            <span class="align-middle">My Baptisan</span>
                        </a>

                        <!-- item-->
                        <a href="{{ route('publik.my-sidi') }}" class="dropdown-item">
                            <i class="ti ti-certificate me-1 fs-17 align-middle"></i>
                            <span class="align-middle">My Sidi</span>
                        </a>

                        <!-- item-->
                        <a href="{{ route('publik.my-pernikahan') }}" class="dropdown-item">
                            <i class="ti ti-heart-handshake me-1 fs-17 align-middle"></i>
                            <span class="align-middle">My Pernikahan</span>
                        </a>
                        @endif

                        <div class="dropdown-divider"></div>

                        <!-- item-->
                        <form method="POST" action="{{ route('logout') }}" class="dropdown-item p-0">
                            @csrf
                            <button type="submit" class="btn btn-link dropdown-item active fw-semibold text-danger w-100 text-start">
                                <i class="ti ti-logout me-1 fs-17 align-middle"></i>
                                <span class="align-middle">Sign Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth
        </div>
    </div>
</header>
