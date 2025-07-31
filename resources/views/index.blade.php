@extends('layout.app')
@section('title', 'Beranda - GMIT Pelita Ne\'e')
@section('page-title', 'Selamat Datang di GMIT Pelita Ne\'e')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item active">Beranda</li>
@endsection
@section('content')
<div class="row">
    <!-- Hero Carousel -->
    <div class="col-lg-12">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div id="heroCarousel" class="carousel carousel-dark slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active" data-bs-interval="5000">
                            <img src="{{ asset('assets/images/church-1.jpg') }}" width="100%" height="400" class="d-block w-100 object-fit-cover" alt="GMIT Pelita Ne'e">
                            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                                <h3 class="text-white fw-bold">Selamat Datang di GMIT Pelita Ne'e</h3>
                                <p class="text-white">Gereja yang melayani dengan kasih dan memberdayakan jemaat dalam iman kristus</p>
                            </div>
                        </div>
                        <div class="carousel-item" data-bs-interval="5000">
                            <img src="{{ asset('assets/images/church-2.jpg') }}" width="100%" height="400" class="d-block w-100 object-fit-cover" alt="Ibadah GMIT Pelita Ne'e">
                            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                                <h3 class="text-white fw-bold">Ibadah Mingguan</h3>
                                <p class="text-white">Bergabunglah dalam ibadah mingguan setiap hari Minggu pukul 08.00 WITA</p>
                            </div>
                        </div>
                        <div class="carousel-item" data-bs-interval="5000">
                            <img src="{{ asset('assets/images/church-3.jpg') }}" width="100%" height="400" class="d-block w-100 object-fit-cover" alt="Pelayanan GMIT Pelita Ne'e">
                            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                                <h3 class="text-white fw-bold">Pelayanan Pastoral</h3>
                                <p class="text-white">Kami siap melayani kebutuhan rohani jemaat dengan penuh kasih</p>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div> <!-- end col -->
    <div class="col-12">
        <div class="card">
            <h5 class="card-header bg-light">Sejarah Singkat</h5>
            <div class="card-body">
                <h5 class="card-title">Special title treatment</h5>
                <p class="card-text">With supporting text below as a natural lead-in to
                    additional content.</p>
                <a href="javascript: void(0);" class="btn btn-primary">Go somewhere</a>
            </div> <!-- end card-body-->
        </div> <!-- end card-->
        <div class="row">
            <div class="col-xxl-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center border-bottom border-dashed">
                        <h4 class="header-title">Visi & Misi</h4>
                    </div>

                    <div class="card-body">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto dolor perspiciatis aut consequatur sint iure quam, eaque dicta aperiam vitae recusandae ab. Rerum ex mollitia hic cum ratione doloremque voluptatibus.
                    </div>
                </div> <!-- end card-->
            </div> <!-- end col-->

            <div class="col-xxl-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center border-bottom border-dashed">
                        <h4 class="header-title">Struktur Organisasi</h4>
                    </div>

                    <div class="card-body">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto dolor perspiciatis aut consequatur sint iure quam, eaque dicta aperiam vitae recusandae ab. Rerum ex mollitia hic cum ratione doloremque voluptatibus.
                    </div>
                </div> <!-- end card-->
            </div> <!-- end col-->
        </div> <!-- end row-->
    </div> <!-- end col-->
</div> <!-- end row-->
@endsection
