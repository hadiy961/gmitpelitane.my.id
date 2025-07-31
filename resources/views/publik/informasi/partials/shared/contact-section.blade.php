<div class="card mt-3 border-0 shadow-lg">
    <div class="card-header bg-gradient-dark text-white border-0" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);">
        <div class="d-flex align-items-center">
            <div class="bg-white bg-opacity-20 rounded-circle p-2 me-3">
                <svg class="icon icon-tabler icon-tabler-phone text-white" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                </svg>
            </div>
            <h5 class="card-title mb-0 fw-bold">Informasi Kontak</h5>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <!-- Informasi Gereja -->
            <div class="col-lg-6">
                <div class="h-100 p-3 bg-light rounded-3 border-start border-5 border-primary">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle p-2 me-3">
                            <svg class="icon icon-tabler icon-tabler-building-church text-white" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 21l18 0"/>
                                <path d="M10 21v-4a2 2 0 0 1 2 -2h0a2 2 0 0 1 2 2v4"/>
                                <path d="M6 21v-7m-2 2l8 -8l8 8m-2 -2v7"/>
                                <path d="M12 11m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                <path d="M10 6l2 -2l2 2"/>
                                <path d="M12 4v2"/>
                            </svg>
                        </div>
                        <h6 class="mb-0 fw-bold text-primary">Informasi Gereja</h6>
                    </div>

                    @if($webSetting && $webSetting->logo_path)
                        <div class="text-center mb-3">
                            <img src="{{ asset('storage/' . $webSetting->logo_path) }}"
                                 alt="Logo {{ $webSetting->app_name }}"
                                 class="img-fluid rounded shadow-sm"
                                 style="max-height: 60px;">
                        </div>
                    @endif

                    <div class="mb-3">
                        <h6 class="fw-bold text-dark mb-1">{{ $webSetting->app_name ?? 'GMIT Pelita Ne\'e' }}</h6>
                        @if($webSetting && $webSetting->tagline)
                            <p class="text-muted fst-italic small mb-0">"{{ $webSetting->tagline }}"</p>
                        @endif
                    </div>

                    <div class="contact-info">
                        @if($webSetting && $webSetting->address)
                            <div class="d-flex align-items-start mb-2">
                                <div class="bg-danger bg-opacity-10 rounded-circle p-1 me-2 mt-1">
                                    <svg class="icon icon-tabler icon-tabler-map-pin text-danger" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/>
                                        <path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z"/>
                                    </svg>
                                </div>
                                <small class="text-muted">{{ $webSetting->address }}</small>
                            </div>
                        @endif

                        @if($webSetting && $webSetting->phone)
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-success bg-opacity-10 rounded-circle p-1 me-2">
                                    <svg class="icon icon-tabler icon-tabler-phone text-success" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                                    </svg>
                                </div>
                                <small class="text-muted">{{ $webSetting->phone }}</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Kontak Pelayanan -->
            <div class="col-lg-6">
                <div class="h-100 p-3 bg-light rounded-3 border-start border-5 border-success">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success rounded-circle p-2 me-3">
                            <svg class="icon icon-tabler icon-tabler-user-circle text-white" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                                <path d="M12 2v2"/>
                                <path d="M16.2 7.8l1.4 -1.4"/>
                                <path d="M20 12h2"/>
                                <path d="M16.2 16.2l1.4 1.4"/>
                                <path d="M12 20v2"/>
                                <path d="M7.8 16.2l-1.4 1.4"/>
                                <path d="M4 12h-2"/>
                                <path d="M7.8 7.8l-1.4 -1.4"/>
                            </svg>
                        </div>
                        <h6 class="mb-0 fw-bold text-success">Kontak Pelayanan</h6>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold text-dark mb-1">Pendeta/Pengurus Gereja</h6>
                        <p class="text-muted small mb-0">Pelayanan {{ $serviceType ?? 'Gereja' }}</p>
                    </div>

                    <div class="contact-info mb-3">
                        @if($webSetting && $webSetting->email)
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-1 me-2">
                                    <svg class="icon icon-tabler icon-tabler-mail text-warning" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 5a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14z"/>
                                        <path d="M3 7l9 6l9 -6"/>
                                    </svg>
                                </div>
                                <small class="text-muted">{{ $webSetting->email }}</small>
                            </div>
                        @endif

                        <div class="d-flex align-items-center mb-2">
                            <div class="bg-info bg-opacity-10 rounded-circle p-1 me-2">
                                <svg class="icon icon-tabler icon-tabler-clock text-info" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                    <path d="M12 7v5l3 3"/>
                                </svg>
                            </div>
                            <small class="text-muted">Senin - Jumat, 08:00 - 16:00 WITA</small>
                        </div>
                    </div>

                    @if($webSetting && ($webSetting->facebook_url || $webSetting->instagram_url || $webSetting->youtube_url))
                        <div class="mt-3">
                            <p class="small text-muted mb-2">Ikuti kami:</p>
                            <div class="d-flex gap-2">
                                @if($webSetting->facebook_url)
                                    <a href="{{ $webSetting->facebook_url }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                        <svg class="icon icon-tabler icon-tabler-brand-facebook" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3"/>
                                        </svg>
                                    </a>
                                @endif
                                @if($webSetting->instagram_url)
                                    <a href="{{ $webSetting->instagram_url }}" class="btn btn-sm btn-outline-danger" target="_blank">
                                        <svg class="icon icon-tabler icon-tabler-brand-instagram" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 4m0 4a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z"/>
                                            <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/>
                                            <path d="M16.5 7.5l0 .01"/>
                                        </svg>
                                    </a>
                                @endif
                                @if($webSetting->youtube_url)
                                    <a href="{{ $webSetting->youtube_url }}" class="btn btn-sm btn-outline-danger" target="_blank">
                                        <svg class="icon icon-tabler icon-tabler-brand-youtube" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M3 5m0 4a4 4 0 0 1 4 -4h10a4 4 0 0 1 4 4v6a4 4 0 0 1 -4 4h-10a4 4 0 0 1 -4 -4z"/>
                                            <path d="M10 9l5 3l-5 3z"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3 text-center">
                    @if($serviceType == 'Pernikahan')
                        <h6 class="mb-2 fw-bold text-primary">Siap untuk Memulai Hidup Baru Bersama?</h6>
                        <p class="text-muted small mb-3">Hubungi kami untuk informasi lebih lanjut dan bimbingan persiapan pernikahan kudus</p>
                        <a href="{{ route('publik.pendaftaran.pernikahan') }}" class="btn btn-primary btn-sm">
                            <svg class="icon icon-tabler icon-tabler-plus me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 5l0 14"/>
                                <path d="M5 12l14 0"/>
                            </svg>Daftar Pernikahan
                        </a>
                    @elseif($serviceType == 'Peneguhan Sidi')
                        <h6 class="mb-2 fw-bold text-primary">Siap untuk Mengikuti Peneguhan Sidi?</h6>
                        <p class="text-muted small mb-3">Hubungi kami untuk informasi lebih lanjut dan bimbingan persiapan peneguhan sidi</p>
                        <a href="{{ route('publik.pendaftaran.sidi') }}" class="btn btn-primary btn-sm">
                            <svg class="icon icon-tabler icon-tabler-plus me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 5l0 14"/>
                                <path d="M5 12l14 0"/>
                            </svg>Daftar Peneguhan Sidi
                        </a>
                    @else
                        <h6 class="mb-2 fw-bold text-primary">Siap untuk Mengikuti Pembaptisan?</h6>
                        <p class="text-muted small mb-3">Hubungi kami untuk informasi lebih lanjut dan bimbingan persiapan pembaptisan kudus</p>
                        <a href="{{ route('publik.pendaftaran.baptisan-kudus') }}" class="btn btn-primary btn-sm">
                            <svg class="icon icon-tabler icon-tabler-plus me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 5l0 14"/>
                                <path d="M5 12l14 0"/>
                            </svg>Daftar Pembaptisan
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
