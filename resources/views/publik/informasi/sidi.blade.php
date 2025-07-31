@extends('layout.app')

@section('title', 'Data Pendaftaran Peneguhan Sidi')
@section('page-title', 'Peneguhan Sidi')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/informasi') }}">Informasi</a></li>
    <li class="breadcrumb-item active">Peneguhan Sidi</li>
@endsection

@section('content')
<!-- Informasi Peneguhan Sidi -->
@include('publik.informasi.partials.sidi.info-section')

<!-- Prosedur Pendaftaran -->
@include('publik.informasi.partials.sidi.procedure-section')

<!-- Statistik -->
@include('publik.informasi.partials.sidi.statistics-section')

<!-- Data Pendaftaran -->
@include('publik.informasi.partials.sidi.data-section')

<!-- Informasi Tambahan -->
@include('publik.informasi.partials.sidi.additional-info')

<!-- Kontak Informasi -->
@include('publik.informasi.partials.shared.contact-section', ['serviceType' => 'Peneguhan Sidi'])
@endsection

@section('scripts')
@include('publik.informasi.partials.shared.scripts', ['tableId' => 'sidiTable'])
@endsection
