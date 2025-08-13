@extends('layout.app')

@section('title', $kategori->nama)
@section('page-title', $kategori->nama)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/ibadah') }}">Ibadah</a></li>
    <li class="breadcrumb-item active">{{ $kategori->nama }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <img src="{{ $kategori->foto ? asset('storage/' . $kategori->foto) : asset('assets/images/default-image.jpg') }}"
                 class="card-img-top" height="400px" style="width:100%;height:550px;" alt="{{ $kategori->nama }}">

            <div class="card-body">
                <div class="row">
                    {{-- LEFT SIDE --}}
                    <div class="col-lg-8">
                        {{-- Deskripsi --}}
                        <div class="card mb-3">
                            <h5 class="card-header bg-light">Deskripsi</h5>
                            <div class="card-body">
                                <p class="card-text">{{ $kategori->deskripsi ?: 'Belum ada deskripsi.' }}</p>
                            </div>
                        </div>

                        {{-- Informasi Dasar --}}
                        <div class="card mb-3">
                            <h5 class="card-header bg-light">Informasi Dasar</h5>
                            <div class="card-body">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        @php
                                            $lokasi = $kategori->jadwal_aktif->pluck('tempat')->unique()->implode(', ');
                                        @endphp
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Lokasi Ibadah</label>
                                            <p class="lh-lg text-dark fs-6 mb-0">
                                                {{ $lokasi ?? 'Tidak tersedia' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Durasi Ibadah</label>
                                            <p class="lh-lg text-dark fs-6 mb-0">
                                                {{ $kategori->durasi }} menit
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Kelompok Usia</label>
                                            <p class="lh-lg text-dark fs-6 mb-0">
                                                {{ $kategori->usia_target }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Jumlah Sesi</label>
                                            <p class="lh-lg text-dark fs-6 mb-0">
                                                {{ $kategori->jadwal_aktif->count() }} sesi aktif
                                            </p>
                                        </div>
                                    </div>
                                    @php
                                        $hari = $kategori->jadwal_aktif->pluck('tanggal')->map(fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('l'))->unique()->implode(', ');
                                        $jam = $kategori->jadwal_aktif->pluck('jam')->map(fn($j) => \Carbon\Carbon::parse($j)->format('H:i'))->unique()->implode(', ');
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Hari Pelaksanaan</label>
                                            <p class="lh-lg text-dark fs-6 mb-0">
                                                {{ $hari ?: '-' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Waktu Ibadah</label>
                                            <p class="lh-lg text-dark fs-6 mb-0">
                                                {{ $jam ?: '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Jadwal Ibadah --}}
                        <div class="card">
                            <h5 class="card-header bg-light">Jadwal Ibadah</h5>
                            <div class="card-body">
                                @if($kategori->jadwal_aktif->count())
                                    <ul class="list-group">
                                        @foreach($kategori->jadwal_aktif as $jadwal)
                                            <li class="list-group-item">
                                                <strong>{{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') }}</strong> —
                                                {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}
                                                @ {{ $jadwal->tempat }}
                                                <br><span class="text-muted">{{ $jadwal->tema }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted">Belum ada jadwal ibadah aktif.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT SIDE --}}
                    <div class="col-lg-4">
                        <div class="card mb-3">
                            <h5 class="card-header bg-light">Ibadah Lainnya</h5>
                            <div class="card-body">
                                <div class="list-group">
                                    @foreach($kategori_lain as $k)
                                        <a href="{{ route('publik.ibadah.show', $k->slug) }}"
                                           class="list-group-item list-group-item-action {{ $k->id == $kategori->id ? 'active' : '' }}">
                                            {{ $k->nama }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <h5 class="card-header bg-light">Informasi Kontak</h5>
                            <div class="card-body">
                                <div class="border-start border-success border-3 ps-3 mb-3">
                                    <label class="text-secondary small fw-semibold">Nomor Telepon</label>
                                    <p class="lh-lg text-dark fs-6 mb-0">{{ $profil->nomor_telepon }}</p>
                                </div>
                                <div class="border-start border-success border-3 ps-3">
                                    <label class="text-secondary small fw-semibold">Email</label>
                                    <p class="lh-lg text-dark fs-6 mb-0">{{  $profil->email }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- END RIGHT --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
