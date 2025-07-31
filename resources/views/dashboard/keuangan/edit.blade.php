@extends('layout.app')

@section('title', 'Edit Keuangan ' . ucfirst($jenis))
@section('page-title', 'Edit Keuangan: ' . ucfirst($jenis))

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.keuangan.index') }}">Keuangan</a></li>
    <li class="breadcrumb-item active">Edit - {{ ucfirst($jenis) }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">

            <div class="card-header border-bottom d-flex align-items-center">
                <h4 class="mb-0">Form Edit Keuangan {{ ucfirst($jenis) }}</h4>
                <a href="{{ route('dashboard.keuangan.index') }}" class="btn btn-sm btn-secondary ms-auto">Kembali</a>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <x-alert type="warning" />
                @endif

                <form action="{{ route('dashboard.keuangan.update', [$jenis, $data->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('dashboard.keuangan.form', ['submit' => 'Update', 'data' => $data, 'jenis' => $jenis])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
