@extends('layout.app')

@section('title', 'Edit Pendaftaran Pembaptisan Kudus')
@section('page-title', 'Edit Pendaftaran Pembaptisan Kudus')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.baptisan-kudus.index') }}">Pembaptisan Kudus</a></li>
    <li class="breadcrumb-item active">Edit Data</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Ubah Data Pembaptisan</h5>
        <!-- Tombol Modal Persyaratan -->
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSyaratPembaptisan_kudus">
            Persyaratan
        </button>
    </div>

    <div class="card-body">
        <form action="{{ route('dashboard.baptisan-kudus.update', $data->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('dashboard.pembaptisan_kudus.form', ['data' => $data])

            <div class="mt-3">
                <button type="submit" class="btn btn-success">Perbarui</button>
                <a href="{{ route('dashboard.baptisan-kudus.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<!-- Komponen Modal Syarat -->
<x-syarat tipe="pembaptisan_kudus" />
@endsection
