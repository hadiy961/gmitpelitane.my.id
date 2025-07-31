<!DOCTYPE html>
<html lang="id" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <title>@yield('title', 'GMIT Pelita Ne\'e')</title>

    @include('emails.partials.styles')

    @yield('additional_styles')
</head>
<body>
    <!-- Email Wrapper -->
    <div style="background-color: #f8f9fa; padding: 20px 0; min-height: 100vh;">
        <!-- Email Container -->
        <div class="email-container">

            <!-- Header -->
            @include('emails.partials.header')

            <!-- Main Content -->
            <div class="email-content">
                @yield('content')
            </div>

            <!-- Footer -->
            @include('emails.partials.footer')

        </div>
    </div>

    @yield('scripts')
</body>
</html>
