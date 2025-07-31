@extends('layout.app')

@section('title', 'Email Test Center')
@section('page-title', 'Email Test Center')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Email Test</li>
@endsection

@section('content')
<div class="row">
    <!-- Single Email Test -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-envelope-open-text me-2"></i>Single Email Test
                </h5>
            </div>
            <div class="card-body">
                <form id="singleEmailForm">
                    <div class="mb-3">
                        <label for="recipient_email" class="form-label">Email Tujuan</label>
                        <input type="email" class="form-control" id="recipient_email" name="recipient_email"
                               placeholder="test@example.com" required>
                        <small class="text-muted">Email yang akan menerima notifikasi test</small>
                    </div>

                    <div class="mb-3">
                        <label for="baptisan_id" class="form-label">Data Baptisan</label>
                        <select class="form-select" id="baptisan_id" name="baptisan_id" required>
                            <option value="">-- Pilih Data Baptisan --</option>
                            @foreach($baptisanData as $baptisan)
                                <option value="{{ $baptisan->id }}">
                                    {{ $baptisan->nama_lengkap }}
                                    @if($baptisan->user)
                                        ({{ $baptisan->user->email }})
                                    @endif
                                    - {{ $baptisan->status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="notification_type" class="form-label">Tipe Notifikasi</label>
                        <select class="form-select" id="notification_type" name="notification_type" required>
                            <option value="pendaftaran">📝 Pendaftaran</option>
                            <option value="disetujui">✅ Disetujui</option>
                            <option value="ditolak">❌ Ditolak</option>
                            <option value="jadwal_ulang">📅 Jadwal Ulang</option>
                            <option value="jadwal_diubah">🔄 Jadwal Diubah</option>
                            <option value="selesai">🎉 Selesai</option>
                            <option value="reminder">⏰ Reminder</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="email_type" class="form-label">Metode Pengiriman</label>
                        <select class="form-select" id="email_type" name="email_type" required>
                            <option value="direct_mail">📧 Direct Mail (BaptisanMail)</option>
                            <option value="notification">🔔 Notification System</option>
                            <option value="preview">👁️ Preview Only</option>
                        </select>
                        <small class="text-muted">
                            <strong>Direct Mail:</strong> Kirim langsung menggunakan Mailable<br>
                            <strong>Notification:</strong> Kirim melalui sistem notifikasi<br>
                            <strong>Preview:</strong> Tampilkan preview tanpa mengirim
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Test Email
                    </button>
                </form>

                <div id="singleResult" class="mt-3" style="display: none;"></div>
            </div>
        </div>
    </div>

    <!-- Bulk Email Test -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-envelopes-bulk me-2"></i>Bulk Email Test
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Bulk Test:</strong> Mengirim semua 7 tipe notifikasi sekaligus ke satu email untuk testing lengkap.
                </div>

                <form id="bulkEmailForm">
                    <div class="mb-3">
                        <label for="bulk_recipient_email" class="form-label">Email Tujuan</label>
                        <input type="email" class="form-control" id="bulk_recipient_email" name="recipient_email"
                               placeholder="test@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="bulk_baptisan_id" class="form-label">Data Baptisan</label>
                        <select class="form-select" id="bulk_baptisan_id" name="baptisan_id" required>
                            <option value="">-- Pilih Data Baptisan --</option>
                            @foreach($baptisanData as $baptisan)
                                <option value="{{ $baptisan->id }}">
                                    {{ $baptisan->nama_lengkap }}
                                    @if($baptisan->user)
                                        ({{ $baptisan->user->email }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">
                        <i class="fas fa-rocket me-2"></i>Kirim Semua Test Email (7 Email)
                    </button>
                </form>

                <div id="bulkResult" class="mt-3" style="display: none;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Access Panel -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tools me-2"></i>Quick Access
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('email-test.preview', ['type' => 'pendaftaran']) }}"
                           class="btn btn-outline-primary w-100 mb-2" target="_blank">
                            <i class="fas fa-eye me-2"></i>Preview Pendaftaran
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('email-test.preview', ['type' => 'disetujui']) }}"
                           class="btn btn-outline-success w-100 mb-2" target="_blank">
                            <i class="fas fa-eye me-2"></i>Preview Disetujui
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('email-test.preview', ['type' => 'ditolak']) }}"
                           class="btn btn-outline-danger w-100 mb-2" target="_blank">
                            <i class="fas fa-eye me-2"></i>Preview Ditolak
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('email-test.preview', ['type' => 'reminder']) }}"
                           class="btn btn-outline-info w-100 mb-2" target="_blank">
                            <i class="fas fa-eye me-2"></i>Preview Reminder
                        </a>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="card-title">Email Configuration</h6>
                                <p class="text-muted small">
                                    <strong>MAIL_MAILER:</strong> {{ config('mail.default') }}<br>
                                    <strong>MAIL_HOST:</strong> {{ config('mail.mailers.smtp.host') }}<br>
                                    <strong>FROM:</strong> {{ config('mail.from.address') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="card-title">Available Data</h6>
                                <p class="text-muted small">
                                    <strong>Users:</strong> {{ $users->count() }} users<br>
                                    <strong>Baptisan:</strong> {{ $baptisanData->count() }} records<br>
                                    <strong>Templates:</strong> 7 notification types
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="card-title">Queue Status</h6>
                                <p class="text-muted small">
                                    <strong>Mode:</strong> Direct Sending<br>
                                    <strong>Queue:</strong> Disabled<br>
                                    <strong>Status:</strong> <span class="text-success">Ready</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk validasi email
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Single Email Form
    document.getElementById('singleEmailForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const resultDiv = document.getElementById('singleResult');
        const email = formData.get('recipient_email');

        // Validasi email
        if (!isValidEmail(email)) {
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error!</strong> Format email tidak valid: ${email}
                </div>
            `;
            return;
        }

        // Show loading
        resultDiv.style.display = 'block';
        resultDiv.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-spinner fa-spin me-2"></i>Mengirim email test...
            </div>
        `;

        fetch('{{ route("email-test.send") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                let content = `
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Success!</strong> ${data.message}
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Detail Pengiriman</h6>
                        </div>
                        <div class="card-body">
                `;

                for (const [key, value] of Object.entries(data.details)) {
                    content += `<p class="mb-1"><strong>${key}:</strong> ${value}</p>`;
                }

                if (data.details.preview_url) {
                    content += `<a href="${data.details.preview_url}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="fas fa-external-link-alt me-1"></i>Buka Preview
                    </a>`;
                }

                content += `
                        </div>
                    </div>
                `;

                resultDiv.innerHTML = content;
            } else {
                resultDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Error!</strong> ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-bug me-2"></i>
                    <strong>Error!</strong> Network error: ${error.message}
                </div>
            `;
        });
    });

    // Bulk Email Form
    document.getElementById('bulkEmailForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const resultDiv = document.getElementById('bulkResult');
        const email = formData.get('recipient_email');

        // Validasi email
        if (!isValidEmail(email)) {
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Error!</strong> Format email tidak valid: ${email}
                </div>
            `;
            return;
        }

        // Show loading
        resultDiv.style.display = 'block';
        resultDiv.innerHTML = `
            <div class="alert alert-warning">
                <i class="fas fa-spinner fa-spin me-2"></i>
                <strong>Mengirim bulk email test...</strong><br>
                <small>Ini akan mengirim 7 email dengan delay 1 detik antar email. Mohon tunggu...</small>
            </div>
        `;        fetch('{{ route("email-test.bulk") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            let content = `
                <div class="alert alert-${data.summary.failed > 0 ? 'warning' : 'success'}">
                    <i class="fas fa-chart-pie me-2"></i>
                    <strong>Bulk Test Completed!</strong><br>
                    Total: ${data.summary.total} | Success: ${data.summary.success} | Failed: ${data.summary.failed}
                </div>
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Detail Results</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Message</th>
                                    </tr>
                                </thead>
                                <tbody>
            `;

            data.results.forEach(result => {
                const statusClass = result.status === 'success' ? 'success' : 'danger';
                const statusIcon = result.status === 'success' ? 'check' : 'times';

                content += `
                    <tr>
                        <td><strong>${result.type}</strong></td>
                        <td><span class="badge bg-${statusClass}"><i class="fas fa-${statusIcon} me-1"></i>${result.status}</span></td>
                        <td><small>${result.message}</small></td>
                    </tr>
                `;
            });

            content += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;

            resultDiv.innerHTML = content;
        })
        .catch(error => {
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-bug me-2"></i>
                    <strong>Error!</strong> Network error: ${error.message}
                </div>
            `;
        });
    });
});
</script>
@endsection
