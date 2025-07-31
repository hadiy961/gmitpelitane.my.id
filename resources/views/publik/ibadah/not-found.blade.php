@extends('layout.app')

@section('title', 'Kategori Tidak Ditemukan')
@section('page-title', 'Kategori Tidak Ditemukan')

@section('content')
<div class="alert alert-warning text-center">
    <h4 class="mb-3">Kategori ibadah tidak ditemukan</h4>
    <p>Maaf, kategori ibadah dengan slug <code>{{ $slug }}</code> tidak tersedia atau sudah nonaktif.</p>
    <a href="{{ url('/ibadah') }}" class="btn btn-secondary mt-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Ibadah
    </a>
</div>
@endsection
