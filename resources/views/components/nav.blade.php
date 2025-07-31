@php
    use Illuminate\Support\Facades\Auth;

    $path = '/' . request()->path();

    // Tentukan file menu berdasarkan route prefix
    $menuFile = 'menu.json';
    if (request()->is('dashboard*') ) {
        $menuFile = 'menu-dashboard.json';
    }

    $menus = json_decode(file_get_contents(resource_path("data/{$menuFile}")), true);
@endphp


<ul class="navbar-nav w-100">
    @foreach ($menus as $menu)
        @php
            $isActive = false;
            $isDropdown = isset($menu['children']);
            $rightAlign = $menu['right'] ?? false;

            // Skip Dashboard menu jika user belum login atau bukan admin
            if ($menu['title'] === 'Dashboard') {
                if (!Auth::check() || !Auth::user()->hasRole('admin')) {
                    continue;
                }
            }

            // Skip menu Pendaftaran jika user belum login
            if ($menu['title'] === 'Pendaftaran' && !Auth::check()) {
                continue;
            }

            if (!$isDropdown && ($menu['exact'] ?? false)) {
                $isActive = $path === $menu['url'];
            } elseif (!$isDropdown) {
                $isActive = str_starts_with($path, $menu['url']);
            }

            if ($isDropdown) {
                $isActive = collect($menu['children'])->contains(fn($item) => $path === $item['url']);
            }
        @endphp

        @if ($isDropdown)
            <li class="nav-item dropdown hover-dropdown {{ $rightAlign ? 'ms-auto' : '' }}">
                <a class="nav-link dropdown-toggle drop-arrow-none" href="#" data-bs-toggle="dropdown">
                    <span class="menu-text">{{ $menu['title'] }}</span>
                    <div class="menu-arrow"></div>
                </a>
                <div class="dropdown-menu ">
                    @foreach ($menu['children'] as $child)
                        <a href="{{ url($child['url']) }}" class="dropdown-item {{ $path === $child['url'] ? 'active' : '' }}">
                            {{ $child['title'] }}
                        </a>
                    @endforeach
                </div>
            </li>
        @else
            <li class="nav-item {{ $isActive ? 'active' : '' }} {{ $rightAlign ? 'ms-auto' : '' }}">
                <a class="nav-link" href="{{ url($menu['url']) }}">
                    <span class="menu-text">{{ $menu['title'] }}</span>
                </a>
            </li>
        @endif
    @endforeach

    <!-- Authentication Links (hanya untuk frontend, bukan dashboard) -->
    @if (!request()->is('dashboard*'))
        @if (!Auth::check())
            <li class="nav-item ms-auto">
                <a class="nav-link" href="{{ route('login') }}">
                    <span class="menu-text">Masuk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('register') }}">
                    <span class="menu-text">Daftar</span>
                </a>
            </li>
        @endif
    @endif
</ul>
