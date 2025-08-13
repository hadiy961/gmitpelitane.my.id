@extends('layout.app')

@section('title', 'Tambah Jadwal Ibadah')
@section('page-title', 'Tambah Jadwal Ibadah')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.jadwal-ibadah.index') }}">Jadwal Ibadah</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('dashboard.jadwal-ibadah.store') }}" method="POST">
            @csrf

            @include('dashboard.jadwal_ibadah.form')

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('dashboard.jadwal-ibadah.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
