@extends('layout.app')

@section('title', 'Data Pendaftaran Pembaptisan')
@section('page-title', 'Pembaptisan Kudus')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/informasi') }}">Informasi</a></li>
    <li class="breadcrumb-item active">Pembaptisan Kudus</li>
@endsection

@section('content')
<!-- Informasi Pembaptisan Kudus -->
@include('publik.informasi.partials.baptisan_kudus.info-section')

<!-- Prosedur Pendaftaran -->
@include('publik.informasi.partials.baptisan_kudus.procedure-section')

<!-- Statistik -->
@include('publik.informasi.partials.baptisan_kudus.statistics-section')

<!-- Data Pendaftaran -->
@include('publik.informasi.partials.baptisan_kudus.data-section')

<!-- Informasi Tambahan -->
@include('publik.informasi.partials.baptisan_kudus.additional-info')

<!-- Kontak Informasi -->
@include('publik.informasi.partials.shared.contact-section', ['serviceType' => 'Pembaptisan Kudus'])
@endsection

@section('scripts')
@include('publik.informasi.partials.shared.scripts', ['tableId' => 'baptisanTable'])
@endsection
