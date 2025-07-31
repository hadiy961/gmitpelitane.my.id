@extends('layout.app')

@section('title', 'Daftar Kategori Ibadah')
@section('page-title', 'Kategori Ibadah')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Kategori Ibadah</li>
@endsection

@section('content')
@php use Illuminate\Support\Str; @endphp

<div class="row">
    <div class="col-md-12">
        <div class="card">

            <div class="card-header border-bottom border-dashed d-flex align-items-center">
                <h4 class="header-title mb-0">Data Kategori Ibadah</h4>
                <a href="{{ route('dashboard.kategori-ibadah.create') }}" class="btn btn-primary ms-auto">
                    <i class="bi bi-plus-lg"></i> Tambah Data
                </a>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <x-alert type="success" :message="session('success')" />
                @endif
                @if (session('error'))
                    <x-alert type="error" :message="session('error')" />
                @endif
                @if ($errors->any())
                    <x-alert type="warning" />
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle text-nowrap" id="kategoriTable" style="width: 100%">
                        <thead class="table-light text-center">
                            <tr>
                                <th style="width: 5%;">ID</th>
                                <th style="width: 15%;">Nama</th>
                                <th>Keterangan</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 15%;">Tanggal Dibuat</th>
                                <th style="width: 10%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                                <tr>
                                    <td class="text-center">#{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ Str::limit($item->deskripsi, 50) }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $item->is_aktif ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="text-center">{{ optional($item->created_at)->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group" aria-label="Aksi">
                                            <a href="{{ route('dashboard.kategori-ibadah.show', $item->id) }}" class="btn btn-sm btn-primary" title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.kategori-ibadah.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('dashboard.kategori-ibadah.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div> <!-- end card-body -->

        </div> <!-- end card -->
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#kategoriTable').DataTable({
            pageLength: 10,
            responsive: true,
            autoWidth: false,
            columnDefs: [
                { targets: [0, 3, 4, 5], className: 'text-center' }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                paginate: {
                    previous: "<",
                    next: ">"
                }
            }
        });
    });
</script>
@endsection
