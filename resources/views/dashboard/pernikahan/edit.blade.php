@extends('layout.app')

@section('title', 'Edit Data Pernikahan')
@section('page-title', 'Edit Pernikahan')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.pernikahan.index') }}">Pernikahan</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('dashboard.pernikahan.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('dashboard.pernikahan.form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('dashboard.pernikahan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
