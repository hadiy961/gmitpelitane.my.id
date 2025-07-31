@extends('layout.app')

@section('title', 'Detail Jadwal Ibadah')
@section('page-title', 'Detail Jadwal Ibadah')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.jadwal-ibadah.index') }}">Jadwal Ibadah</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header border-bottom">
        <h5 class="mb-0">Informasi Jadwal Ibadah</h5>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Kategori Ibadah</dt>
            <dd class="col-sm-9">
                <a href="{{ route('dashboard.kategori-ibadah.show', $jadwal->kategoriIbadah->id) }}" class="text-decoration-none">
        {{ $jadwal->kategoriIbadah->nama }}
        <i class="bi bi-box-arrow-up-right ms-1"></i>
    </a>
            </dd>

            <dt class="col-sm-3">Tanggal</dt>
            <dd class="col-sm-9">{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</dd>

            <dt class="col-sm-3">Jam</dt>
            <dd class="col-sm-9">{{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}</dd>

            <dt class="col-sm-3">Tempat</dt>
            <dd class="col-sm-9">{{ $jadwal->tempat }}</dd>

            <dt class="col-sm-3">Bahasa</dt>
            <dd class="col-sm-9">{{ $jadwal->bahasa }}</dd>

            <dt class="col-sm-3">Pendeta</dt>
            <dd class="col-sm-9">{{ $jadwal->pendeta }}</dd>

            <dt class="col-sm-3">Tema</dt>
            <dd class="col-sm-9">{{ $jadwal->tema }}</dd>

            <dt class="col-sm-3">Liturgis</dt>
            <dd class="col-sm-9">{!! nl2br(e($jadwal->liturgis)) !!}</dd>

            <dt class="col-sm-3">Keterangan</dt>
            <dd class="col-sm-9">{{ $jadwal->keterangan }}</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">
                <span class="badge {{ $jadwal->is_aktif ? 'bg-success' : 'bg-secondary' }}">
                    {{ $jadwal->is_aktif ? 'Aktif' : 'Nonaktif' }}
                </span>
            </dd>

            <dt class="col-sm-3">Dibuat pada</dt>
            <dd class="col-sm-9">{{ optional($jadwal->created_at)->format('d M Y H:i') }}</dd>
        </dl>
    </div>
</div>

{{-- INFORMASI KATEGORI --}}
@if($jadwal->jenisIbadah)
<div class="card mb-4">
    <div class="card-header border-bottom">
        <h5 class="mb-0">Informasi Kategori Ibadah</h5>
    </div>
    <div class="card-body">
        <p><strong>Nama:</strong> {{ $jadwal->jenisIbadah->nama }}</p>
        <p><strong>Deskripsi:</strong> {{ $jadwal->jenisIbadah->deskripsi }}</p>
        <p><strong>Status:</strong>
            <span class="badge {{ $jadwal->jenisIbadah->is_aktif ? 'bg-success' : 'bg-secondary' }}">
                {{ $jadwal->jenisIbadah->is_aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
        </p>
    </div>
</div>
@endif

{{-- JADWAL LAIN DALAM KATEGORI SAMA --}}
@if(count($jadwal_lain) > 0)
<div class="card">
    <div class="card-header border-bottom">
        <h5 class="mb-0">Jadwal Lain dalam Kategori yang Sama</h5>
    </div>
    <div class="card-body">
        <ul class="list-group">
            @foreach($jadwal_lain as $item)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</strong> — {{ $item->jam }} @ {{ $item->tempat }}
                        <br><small>{{ $item->tema }}</small>
                    </div>
                    <a href="{{ route('dashboard.jadwal-ibadah.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endif
@endsection
