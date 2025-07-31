@extends('layout.app')

@section('title', 'Data Pendaftaran Pernikahan')
@section('page-title', 'Pernikahan')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/informasi') }}">Informasi</a></li>
    <li class="breadcrumb-item active">Pernikahan</li>
@endsection

@section('content')
<!-- Informasi Pernikahan -->
@include('publik.informasi.partials.pernikahan.info-section')

<!-- Prosedur Pendaftaran -->
@include('publik.informasi.partials.pernikahan.procedure-section')

<!-- Statistik -->
@include('publik.informasi.partials.pernikahan.statistics-section')

<!-- Data Pendaftaran -->
@include('publik.informasi.partials.pernikahan.data-section')

<!-- Informasi Tambahan -->
@include('publik.informasi.partials.pernikahan.additional-info')

<!-- Kontak Informasi -->
@include('publik.informasi.partials.shared.contact-section', ['serviceType' => 'Pernikahan'])
@endsection

@section('scripts')
@include('publik.informasi.partials.shared.scripts', ['tableId' => 'pernikahanTable'])
@endsection
