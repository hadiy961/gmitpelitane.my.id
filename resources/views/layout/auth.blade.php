<!DOCTYPE html>
<html lang="en">

@include('layout.partials.top')

<body>

    @yield('styles')
    @yield('content')
    @yield('scripts')
    @include('layout.partials.scripts')

</body>

</html>