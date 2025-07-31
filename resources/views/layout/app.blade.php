<!DOCTYPE html>
<html lang="en" data-layout="topnav">

@include('layout.partials.top')

<body>
    <!-- Begin page -->
    <div class="wrapper">

        <!-- Topbar Start -->
        @include('layout.partials.header')
        <!-- Topbar End -->


        <!-- Horizontal Menu Start -->
        <header class="topnav">
            <nav class="navbar navbar-expand-lg">
                <nav class="page-container">
                    <div class="collapse navbar-collapse" id="topnav-menu-content">

                        @include('components.nav')
                    </div>
                </nav>
            </nav>
        </header>

        <!-- Horizontal Menu End -->

        @yield('styles')
        <style>
            .carousel-item img {
                height: 400px;
                object-fit: cover; /* menjaga aspek rasio & mengisi area */
            }
        </style>

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->
        <div class="page-content">

            <div class="page-container">


                <div class="page-title-head d-flex align-items-sm-center flex-sm-row flex-column gap-2">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 text-uppercase fw-bold mb-0">@yield('page-title')</h4>
                    </div>

                    @include('layout.partials.breadcrumbs')
                </div>



                @yield('content')

            </div> <!-- container -->

            <!-- Footer Start -->
            @include('layout.partials.footer')
            <!-- end Footer -->

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    @include('layout.partials.settings')
    <!-- End Theme Settings -->

    @include('layout.partials.scripts')
    @yield('scripts')

</body>

</html>
