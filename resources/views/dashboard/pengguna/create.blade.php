@extends('layout.app')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.pengguna.index') }}">Kelola Pengguna</a></li>
    <li class="breadcrumb-item active">Tambah Pengguna</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header border-bottom border-dashed">
        <h5 class="mb-0">Form Tambah Pengguna</h5>
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dashboard.pengguna.store') }}" method="POST">
            @csrf
            @include('dashboard.pengguna.form')
        </form>
    </div>
</div>
@endsection
