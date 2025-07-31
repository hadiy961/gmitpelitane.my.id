@extends('layout.app')

@section('title', 'Ibadah')
@section('page-title', 'Ibadah')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
    <li class="breadcrumb-item active">Ibadah</li>
@endsection

@section('content')
<div class="row">
    @forelse($kategori as $item)
        <div class="col-lg-4 mb-4">
            <div class="card border-primary border border-dashed h-100">
                <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('assets/images/default-image.jpg') }}"
                     class="card-img-top" alt="Kategori Ibadah"
                     style="height: 180px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-primary">{{ $item->nama }}</h5>
                    <p class="card-text flex-grow-1">
                        {{ \Illuminate\Support\Str::limit($item->deskripsi, 100) }}
                    </p>

                    <ul class="list-unstyled small text-muted mb-3">
                        <li><i class="bi bi-clock"></i> Durasi: {{ $item->durasi }} menit</li>
                        <li><i class="bi bi-people"></i> Usia: {{ $item->usia_target }}</li>
                        <li><i class="bi bi-calendar3"></i> Sesi aktif: {{ $item->jadwal_aktif->count() }}</li>
                    </ul>

                    <a href="{{ route('publik.ibadah.show', $item->slug) }}" class="btn btn-primary btn-sm mt-auto">
                        <i class="bi bi-eye"></i> Lihat Jadwal
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                Belum ada kategori ibadah yang tersedia.
            </div>
        </div>
    @endforelse
</div>
@endsection
