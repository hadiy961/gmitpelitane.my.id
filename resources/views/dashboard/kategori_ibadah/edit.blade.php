@extends('layout.app')

@section('title', 'Edit Kategori Ibadah')
@section('page-title', 'Edit Kategori Ibadah')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.kategori-ibadah.index') }}">Kategori Ibadah</a></li>
    <li class="breadcrumb-item active">Edit Kategori Ibadah</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border">
            <div class="card-body">
                <form action="{{ route('dashboard.kategori-ibadah.update', $kategori_ibadah->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('dashboard.kategori_ibadah.form', ['kategori' => $kategori_ibadah])

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">
                           Update
                        </button>
                        <a href="{{ route('dashboard.kategori-ibadah.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
