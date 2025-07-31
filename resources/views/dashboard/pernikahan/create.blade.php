@extends('layout.app')

@section('title', 'Pendaftaran Pernikahan')
@section('page-title', 'Pendaftaran Pernikahan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Formulir Pernikahan</h5>
        <!-- Tombol Modal Persyaratan -->
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSyaratPernikahan">
            Persyaratan
        </button>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.pernikahan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('dashboard.pernikahan.form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('dashboard.pernikahan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<!-- Komponen Modal Syarat -->
<x-syarat tipe="pernikahan" />
@endsection
