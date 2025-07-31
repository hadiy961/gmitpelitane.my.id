@extends('layout.app')

@section('title', 'Detail - ' . ucfirst($jenis))
@section('page-title', 'Detail Administrasi ' . ucfirst($jenis))
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.keuangan.index') }}">Keuangan</a></li>
    <li class="breadcrumb-item active">Detail - {{ ucfirst($jenis) }}</li>
@endsection
@section('content')
<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-4">Tanggal</dt>
            <dd class="col-sm-8">{{ $data->tanggal }}</dd>

            @if(in_array($jenis, ['rayon', 'syukuran', 'lelang']))
            <dt class="col-sm-4">Rayon</dt>
            <dd class="col-sm-8">{{ $data->rayon }}</dd>
            @endif

            @if($jenis === 'syukuran')
            <dt class="col-sm-4">Tempat</dt>
            <dd class="col-sm-8">{{ $data->tempat }}</dd>
            @endif

            @if($jenis === 'lelang')
            <dt class="col-sm-4">Nama Barang</dt>
            <dd class="col-sm-8">{{ $data->nama_barang }}</dd>

            <dt class="col-sm-4">Penjawab</dt>
            <dd class="col-sm-8">{{ $data->nama_penjawab }}</dd>
            @endif



            <dt class="col-sm-4">Keterangan</dt>
            <dd class="col-sm-8">{{ $data->keterangan }}</dd>

            <dt class="col-sm-4">Jumlah</dt>
            <dd class="col-sm-8">{{ number_format($data->jumlah, 2, ',', '.') }}</dd>
        </dl>

        <a href="{{ route('dashboard.keuangan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
