@extends('layout.app')

@section('title', 'Pendaftaran Peneguhan Sidi')
@section('page-title', 'Pendaftaran Peneguhan Sidi')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Formulir Peneguhan Sidi</h5>
        <!-- Tombol Modal Persyaratan -->
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSyaratPeneguhan_sidi">
            Persyaratan
        </button>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.peneguhan-sidi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('dashboard.peneguhan_sidi.form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('dashboard.peneguhan-sidi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<!-- Komponen Modal Syarat -->
<x-syarat tipe="peneguhan_sidi" />
@endsection
