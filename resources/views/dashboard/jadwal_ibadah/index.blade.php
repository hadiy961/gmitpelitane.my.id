@extends('layout.app')

@section('title', 'Daftar Jadwal Ibadah')
@section('page-title', 'Jadwal Ibadah')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Jadwal Ibadah</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">

            <div class="card-header border-bottom border-dashed d-flex align-items-center">
                <h4 class="header-title mb-0">Data Jadwal Ibadah</h4>
                <a href="{{ route('dashboard.jadwal-ibadah.create') }}" class="btn btn-primary ms-auto">
                    <i class="bi bi-plus-lg"></i> Tambah Jadwal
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
                    <table class="table table-bordered table-striped table-hover align-middle text-nowrap" id="jadwalTable" style="width: 100%">
                        <thead class="table-light text-center">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Jenis Ibadah</th>
                                <th>Tempat</th>
                                <th>Pendeta</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th style="width: 12%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwals as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $item->tanggal }}</td>
                                    <td>{{ $item->jam }}</td>
                                    <td>{{ $item->kategoriIbadah->nama ?? '-' }}</td>
                                    <td>{{ $item->tempat }}</td>
                                    <td>{{ $item->pendeta }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $item->is_aktif ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="text-center">{{ optional($item->created_at)->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('dashboard.jadwal-ibadah.show', $item->id) }}" class="btn btn-sm btn-primary" title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.jadwal-ibadah.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('dashboard.jadwal-ibadah.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
        $('#jadwalTable').DataTable({
            pageLength: 10,
            responsive: true,
            autoWidth: false,
            columnDefs: [
                { targets: [0, 6, 7, 8], className: 'text-center' }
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
