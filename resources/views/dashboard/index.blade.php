@extends('layout.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item active"><a href="{{ url('/') }}">Beranda</a></li>
@endsection
@section('content')

<!-- Welcome Header -->
@include('dashboard.partials.welcome-header')

<!-- Statistics Cards -->
@include('dashboard.partials.stats-cards')

<!-- Financial Summary -->
@include('dashboard.partials.financial-summary')

<!-- Charts Section -->
@include('dashboard.partials.charts')

<!-- Recent Activities & Notifications -->
@include('dashboard.partials.recent-activities')

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Auto refresh notifications every 30 seconds
    setInterval(function() {
        if (typeof updateUnreadCount === 'function') {
            updateUnreadCount();
        }
    }, 30000);

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@stack('scripts')
@endsection
