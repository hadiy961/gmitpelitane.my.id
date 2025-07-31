@extends('layout.app')

@section('title', 'Detail Kategori Ibadah')
@section('page-title', 'Detail Kategori Ibadah')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.kategori-ibadah.index') }}">Kategori Ibadah</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informasi Kategori</h5>
                <a href="{{ route('dashboard.kategori-ibadah.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card-body">

                <table class="table table-borderless">
                    <tr>
                        <th style="width: 35%">Nama</th>
                        <td>{{ $kategori->nama }}</td>
                    </tr>
                    <tr>
                        <th>Slug</th>
                        <td>{{ $kategori->slug }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $kategori->deskripsi }}</td>
                    </tr>
                    <tr>
                        <th>Usia Target</th>
                        <td>{{ $kategori->usia_target }}</td>
                    </tr>
                    <tr>
                        <th>Durasi</th>
                        <td>{{ $kategori->durasi }} menit</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge {{ $kategori->is_aktif ? 'bg-success' : 'bg-secondary' }}">
                                {{ $kategori->is_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ optional($kategori->created_at)->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Foto</th>
                        <td>
                            @if($kategori->foto)
                                <img src="{{ asset('storage/' . $kategori->foto) }}" alt="Foto" class="img-thumbnail" style="height: 150px; object-fit: cover;">
                            @else
                                <em>Tidak ada foto</em>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        {{-- JADWAL AKTIF BERDASARKAN KATEGORI --}}
        @if($kategori->jadwal_aktif->count())
        <div class="card shadow-sm border mt-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">Jadwal Ibadah Aktif pada Kategori Ini</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th style="width: 5%">#</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Tempat</th>
                                <th>Tema</th>
                                <th>Pendeta</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategori->jadwal_aktif as $i => $jadwal)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}</td>
                                <td>{{ $jadwal->tempat }}</td>
                                <td>{{ $jadwal->tema }}</td>
                                <td>{{ $jadwal->pendeta }}</td>
                                <td class="text-center">
                                    <a href="{{ route('dashboard.jadwal-ibadah.show', $jadwal->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
