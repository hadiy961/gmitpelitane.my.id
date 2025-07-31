<div class="card border-0 shadow-lg">
    <div class="card-header bg-gradient-light border-0 py-3" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 rounded-circle p-1 me-3">
                <svg class="icon icon-tabler icon-tabler-table text-primary" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 5a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14z"/>
                    <path d="M3 10h18"/>
                    <path d="M10 3v18"/>
                </svg>
            </div>
            <h5 class="card-title mb-0 fw-bold text-dark">Data Pendaftaran Pembaptisan Kudus</h5>
        </div>
    </div>
    <div class="card-body p-4">
        @if($data->count() > 0)
        <div class="table-responsive">
            <table id="baptisanTable" class="table table-hover align-middle" style="width: 100%">
                <thead class="table-light">
                    <tr>
                        <th class="text-center fw-bold">#</th>
                        <th class="fw-bold">Nama Lengkap</th>
                        <th class="fw-bold">Tempat / Tanggal Lahir</th>
                        <th class="text-center fw-bold">Jenis Kelamin</th>
                        <th class="fw-bold">Orang Tua</th>
                        <th class="fw-bold">Nama Saksi</th>
                        <th class="text-center fw-bold">Tanggal Baptisan</th>
                        <th class="text-center fw-bold">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $index => $item)
                        <tr class="border-bottom">
                            <td class="text-center">
                                <span class="badge bg-light text-dark">{{ $index + 1 }}</span>
                            </td>
                            <td>
                                <div>
                                    <strong class="text-primary">{{ $item->nama_lengkap }}</strong>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span class="fw-bold">{{ $item->tempat_lahir }}</span>
                                    <br><small class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d/m/Y') }}</small>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($item->jenis_kelamin == 'L')
                                    <span class="badge bg-primary">
                                        <svg class="icon icon-tabler icon-tabler-gender-male me-1" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M10 14m-5 0a5 5 0 1 0 10 0a5 5 0 1 0 -10 0"/>
                                            <path d="M19 5l-5.4 5.4"/>
                                            <path d="M19 5h-5"/>
                                            <path d="M19 5v5"/>
                                        </svg>L
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <svg class="icon icon-tabler icon-tabler-gender-female me-1" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 9m-5 0a5 5 0 1 0 10 0a5 5 0 1 0 -10 0"/>
                                            <path d="M12 14v7"/>
                                            <path d="M9 18h6"/>
                                        </svg>P
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-success">{{ $item->nama_orang_tua ?? 'Tidak tersedia' }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-info">{{ $item->nama_saksi }}</span>
                            </td>
                            <td class="text-center">
                                @if($item->tanggal_baptisan)
                                    <span class="badge bg-success">{{ \Carbon\Carbon::parse($item->tanggal_baptisan)->format('d M Y') }}</span>
                                @else
                                    <span class="badge bg-secondary">Belum dijadwalkan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark">{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                <svg class="icon icon-tabler icon-tabler-users text-muted" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                </svg>
            </div>
            <h5 class="text-muted fw-bold">Belum Ada Data Pendaftaran</h5>
            <p class="text-muted">Saat ini belum ada data pendaftaran pembaptisan kudus.</p>
            <div class="mt-3">
                <a href="{{ route('publik.pendaftaran.baptisan-kudus') }}" class="btn btn-primary">
                    <svg class="icon icon-tabler icon-tabler-plus me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/>
                        <path d="M5 12l14 0"/>
                    </svg>Daftar Sekarang
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
