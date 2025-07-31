@extends('layout.app')

@section('title', 'Tambah Keuangan ' . ucfirst($jenis))
@section('page-title', 'Tambah Keuangan: ' . ucfirst($jenis))

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('dashboard.keuangan.store', $jenis) }}" method="POST">
            @csrf
            @include('dashboard.keuangan.form', ['submit' => 'Simpan', 'mode' => 'create'])
        </form>
    </div>
</div>
@endsection
