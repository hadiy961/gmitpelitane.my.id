@extends('layout.app')

@section('title', 'Edit Jadwal Ibadah')
@section('page-title', 'Edit Jadwal Ibadah')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.jadwal-ibadah.index') }}">Jadwal Ibadah</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('dashboard.jadwal-ibadah.update', $jadwal->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('dashboard.jadwal_ibadah.form', ['item' => $jadwal])

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('dashboard.jadwal-ibadah.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
