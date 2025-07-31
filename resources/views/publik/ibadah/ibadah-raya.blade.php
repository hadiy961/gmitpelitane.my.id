@extends('layout.app')
@section('title', 'Ibadah Raya')
@section('page-title', 'Ibadah Raya')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/ibadah') }}">Ibadah</a></li>
    <li class="breadcrumb-item active">Ibadah Raya</li>
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <img src="assets/images/small/small-2.jpg" class="card-img-top" height="400" alt="...">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <h5 class="card-header bg-light">Deskripsi</h5>
                            <div class="card-body">
                                <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Nulla ipsam facilis dicta laborum atque fugit sed et minima, eius ab ratione totam. Fuga, totam facere fugiat neque dolorum tempore consequatur!
                                </p>
                            </div> <!-- end card-body-->
                        </div> <!-- end card-->
                        <div class="card">
                            <h5 class="card-header bg-light">Informasi Dasar</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Lokasi Ibadah</label>
                                            <p class="mb-0">
                                                <p class="mb-0 lh-lg text-dark fs-6">
                                                naksdnalsdnasd
                                                </p>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Durasi Ibadah</label>
                                            <p class="mb-0">
                                                <p class="mb-0 lh-lg text-dark fs-6">
                                                maklsdlaksndlkasnd
                                                </p>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Kelompok Usia</label>
                                            <p class="mb-0">
                                                <p class="mb-0 lh-lg text-dark fs-6">
                                                maklsdmalksdlkasd
                                                </p>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Jumlah Sesi</label>
                                            <p class="mb-0">
                                                <p class="mb-0 lh-lg text-dark fs-6">
                                                maklsdmalksdlkasd
                                                </p>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Hari Pelaksanaan</label>
                                            <p class="mb-0">
                                                <p class="mb-0 lh-lg text-dark fs-6">
                                                maklsdmalksdlkasd
                                                </p>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Waktu Ibadah</label>
                                            <p class="mb-0">
                                                <p class="mb-0 lh-lg text-dark fs-6">
                                                maklsdmalksdlkasd
                                                </p>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end card-body-->
                        </div> <!-- end card-->
                        <div class="card">
                            <h5 class="card-header bg-light">Jadwal Ibadah</h5>
                            <div class="card-body">
                                <div id="table-gridjs"></div>
                            </div> <!-- end card-body-->
                        </div> <!-- end card-->
                    </div>

                        <div class="col-lg-4">
                        <div class="card">
                            <h5 class="card-header bg-light">Ibadah Lainnya</h5>
                            <div class="card-body">
                                <div class="list-group">
                                    <a href="ibadah-raya.html" class="list-group-item list-group-item-action active">Ibadah Raya</a>
                                    <a href="kaum-ibu.html" class="list-group-item list-group-item-action">Kaum Ibu</a>
                                    <a href="kaum-bapak.html" class="list-group-item list-group-item-action">Kaum Bapak</a>
                                    <a href="pemuda.html" class="list-group-item list-group-item-action">Pemuda</a>
                                    <a href="part.html" class="list-group-item list-group-item-action">PART</a>
                                    <a href="rumah-tangga.html" class="list-group-item list-group-item-action">Rumah Tangga</a>
                                </div>
                            </div> <!-- end card-body-->
                        </div> <!-- end card-->

                        <div class="card">
                            <h5 class="card-header bg-light">Informasi Kontak</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Nomor Telepon</label>
                                            <p class="mb-0">
                                                <p class="mb-0 lh-lg text-dark fs-6">
                                                naksdnalsdnasd
                                                </p>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Email</label>
                                            <p class="mb-0">
                                                <p class="mb-0 lh-lg text-dark fs-6">
                                                maklsdlaksndlkasnd
                                                </p>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end card-body-->
                        </div> <!-- end card-->

                    </div>
                </div>
            </div> <!-- end card-body -->
        </div> <!-- end card -->
    </div> <!-- end col -->
</div> <!-- end row-->
@endsection
