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
            <h5 class="card-title mb-0 fw-bold text-dark">Data Pendaftaran Pernikahan</h5>
        </div>
    </div>
    <div class="card-body p-4">
        @if($data->count() > 0)
        <div class="table-responsive">
            <table id="pernikahanTable" class="table table-hover align-middle" style="width: 100%">
                <thead class="table-light">
                    <tr>
                        <th class="text-center fw-bold">#</th>
                        <th class="fw-bold">Calon Mempelai Pria</th>
                        <th class="fw-bold">Calon Mempelai Wanita</th>
                        <th class="fw-bold">Tanggal Lahir</th>
                        <th class="fw-bold">Nama Saksi</th>
                        <th class="text-center fw-bold">Tanggal Pernikahan</th>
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
                                    <strong class="text-primary">{{ $item->nama_laki_laki }}</strong>
                                    <br><small class="text-muted">{{ $item->tempat_lahir_laki_laki }}</small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong class="text-danger">{{ $item->nama_perempuan }}</strong>
                                    <br><small class="text-muted">{{ $item->tempat_lahir_perempuan }}</small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <small class="text-primary">♂ {{ \Carbon\Carbon::parse($item->tanggal_lahir_laki_laki)->format('d/m/Y') }}</small>
                                    <br><small class="text-danger">♀ {{ \Carbon\Carbon::parse($item->tanggal_lahir_perempuan)->format('d/m/Y') }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-success">{{ $item->nama_saksi }}</span>
                            </td>
                            <td class="text-center">
                                @if($item->tanggal_pernikahan)
                                    <span class="badge bg-success">{{ \Carbon\Carbon::parse($item->tanggal_pernikahan)->format('d/m/Y') }}</span>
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
                <svg class="icon icon-tabler icon-tabler-hearts text-muted" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M14.017 18l-2.017 2l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.566l-2.441 2.428"/>
                    <path d="M13.5 6.5l2.5 2.5l-2.5 2.5"/>
                </svg>
            </div>
            <h5 class="text-muted fw-bold">Belum Ada Data Pendaftaran</h5>
            <p class="text-muted">Saat ini belum ada data pendaftaran pernikahan.</p>
            <div class="mt-3">
                <a href="{{ route('publik.pendaftaran.pernikahan') }}" class="btn btn-primary">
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
