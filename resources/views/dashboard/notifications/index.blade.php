@extends('layout.app')

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi Admin')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Notifikasi</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Manajemen Notifikasi</h5>
                    <small class="text-muted">Kelola semua notifikasi sistem dan notifikasi jemaat</small>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge bg-primary" id="unread-count">0 Belum Dibaca</span>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="markAllAsRead()">
                        <i class="ti ti-checks me-1"></i>
                        Tandai Semua Dibaca
                    </button>
                </div>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="ti ti-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- DataTable -->
                <div class="table-responsive">
                    <table id="notifications-table" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>User</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data akan dimuat via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#notifications-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("notifications.data") }}',
            type: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        columns: [
            {
                data: 'read_at',
                name: 'read_at',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    if (data === null) {
                        return '<span class="badge bg-primary">Belum Dibaca</span>';
                    } else {
                        return '<span class="badge bg-success">Sudah Dibaca</span>';
                    }
                }
            },
            {
                data: 'type',
                name: 'type',
                render: function(data, type, row) {
                    const icons = {
                        'pendaftaran': '<i class="ti ti-user-plus text-info me-1"></i>Pendaftaran',
                        'disetujui': '<i class="ti ti-check text-success me-1"></i>Disetujui',
                        'ditolak': '<i class="ti ti-x text-danger me-1"></i>Ditolak',
                        'jadwal_diubah': '<i class="ti ti-calendar text-warning me-1"></i>Jadwal Diubah',
                        'jadwal_ulang': '<i class="ti ti-calendar text-warning me-1"></i>Jadwal Ulang',
                        'selesai': '<i class="ti ti-circle-check text-success me-1"></i>Selesai'
                    };
                    return icons[data] || '<i class="ti ti-bell text-primary me-1"></i>Notifikasi';
                }
            },
            {
                data: 'subject',
                name: 'subject',
                render: function(data, type, row) {
                    if (!data && !row.message) return '<span class="text-muted">-</span>';
                    
                    let content = data || row.message || '';
                    const maxLength = 50;
                    
                    let display = '';
                    if (content.length > maxLength) {
                        display = '<span title="' + content + '" data-bs-toggle="tooltip">' + 
                                 content.substring(0, maxLength) + '...</span>';
                    } else {
                        display = content;
                    }
                    
                    // Add type indicator
                    const typeColors = {
                        'pendaftaran': 'info',
                        'disetujui': 'success',
                        'ditolak': 'danger',
                        'jadwal_diubah': 'warning',
                        'jadwal_ulang': 'warning',
                        'selesai': 'success'
                    };
                    
                    const badgeColor = typeColors[row.type] || 'secondary';
                    return '<div class="d-flex flex-column">' +
                           '<span class="mb-1">' + display + '</span>' +
                           '<span class="badge bg-' + badgeColor + ' badge-sm align-self-start">' + 
                           (row.type || 'general') + '</span>' +
                           '</div>';
                }
            },
            {
                data: 'message',
                name: 'message',
                render: function(data, type, row) {
                    if (!data) return '<span class="text-muted">-</span>';
                    
                    const maxLength = 80;
                    if (data.length > maxLength) {
                        return '<span title="' + data + '" data-bs-toggle="tooltip" class="text-wrap">' + 
                               data.substring(0, maxLength) + '...</span>';
                    }
                    return '<span class="text-wrap">' + data + '</span>';
                }
            },
            {
                data: 'user_name',
                name: 'user_name',
                render: function(data, type, row) {
                    if (!data) return '<span class="text-muted">-</span>';
                    
                    let userInfo = '<div class="d-flex align-items-center notification-user">';
                    userInfo += '<i class="ti ti-user me-2 text-primary"></i>';
                    userInfo += '<div>';
                    userInfo += '<span class="fw-medium">' + data + '</span>';
                    if (row.user_email) {
                        userInfo += '<br><small class="text-muted">' + row.user_email + '</small>';
                    }
                    userInfo += '</div>';
                    userInfo += '</div>';
                    
                    return userInfo;
                }
            },
            {
                data: 'created_at',
                name: 'created_at',
                render: function(data, type, row) {
                    // Parse date and format it
                    const date = new Date(data);
                    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    const day = date.getDate().toString().padStart(2, '0');
                    const month = months[date.getMonth()];
                    const year = date.getFullYear();
                    const hours = date.getHours().toString().padStart(2, '0');
                    const minutes = date.getMinutes().toString().padStart(2, '0');

                    return `${day} ${month} ${year} ${hours}:${minutes}`;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    let actions = '<div class="btn-group" role="group">';

                    if (row.read_at === null) {
                        actions += '<button class="btn btn-sm btn-outline-success" onclick="markAsRead(\'' + row.id + '\')" title="Tandai Dibaca"><i class="ti ti-check"></i></button>';
                    } else {
                        actions += '<button class="btn btn-sm btn-outline-warning" onclick="markAsUnread(\'' + row.id + '\')" title="Tandai Belum Dibaca"><i class="ti ti-bell"></i></button>';
                    }

                    if (row.action_url) {
                        actions += '<a href="' + row.action_url + '" class="btn btn-sm btn-outline-primary" title="Lihat Detail" onclick="markAsRead(\'' + row.id + '\')"><i class="ti ti-external-link"></i></a>';
                    }

                    actions += '<button class="btn btn-sm btn-outline-danger" onclick="deleteNotification(\'' + row.id + '\')" title="Hapus"><i class="ti ti-trash"></i></button>';
                    actions += '</div>';

                    return actions;
                }
            }
        ],
        order: [[5, 'desc']], // Sort by created_at desc
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12 col-md-2"B><"col-sm-12 col-md-10">>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        buttons: [
            {
                text: '<i class="ti ti-filter me-1"></i>Semua',
                className: 'btn btn-outline-primary btn-sm filter-btn',
                action: function(e, dt, node, config) {
                    dt.column(0).search('').draw();
                    $('.filter-btn').removeClass('btn-primary').addClass('btn-outline-primary');
                    $(node).removeClass('btn-outline-primary').addClass('btn-primary');
                }
            },
            {
                text: '<i class="ti ti-bell-ringing me-1"></i>Belum Dibaca',
                className: 'btn btn-outline-warning btn-sm filter-btn',
                action: function(e, dt, node, config) {
                    dt.column(0).search('Belum Dibaca').draw();
                    $('.filter-btn').removeClass('btn-primary btn-warning').addClass('btn-outline-primary btn-outline-warning');
                    $(node).removeClass('btn-outline-warning').addClass('btn-warning');
                }
            },
            {
                text: '<i class="ti ti-bell-check me-1"></i>Sudah Dibaca',
                className: 'btn btn-outline-success btn-sm filter-btn',
                action: function(e, dt, node, config) {
                    dt.column(0).search('Sudah Dibaca').draw();
                    $('.filter-btn').removeClass('btn-primary btn-success').addClass('btn-outline-primary btn-outline-success');
                    $(node).removeClass('btn-outline-success').addClass('btn-success');
                }
            }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
        },
        responsive: true,
        initComplete: function() {
            updateUnreadCount();
            // Initialize tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();
        },
        drawCallback: function() {
            // Re-initialize tooltips after each redraw
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });

    // Update unread count
    function updateUnreadCount() {
        $.get('{{ route("notifications.unread-count") }}', function(data) {
            $('#unread-count').text(data.count + ' Belum Dibaca');
        });
    }

    // Mark notification as read
    window.markAsRead = function(notificationId) {
        $.post(`/notifications/${notificationId}/read`, {
            _token: $('meta[name="csrf-token"]').attr('content')
        })
        .done(function(data) {
            if (data.success) {
                table.ajax.reload(null, false);
                updateUnreadCount();
                showToast('Notifikasi berhasil ditandai sebagai dibaca', 'success');
            }
        })
        .fail(function() {
            showToast('Terjadi kesalahan', 'error');
        });
    };

    // Mark notification as unread
    window.markAsUnread = function(notificationId) {
        $.post(`/notifications/${notificationId}/unread`, {
            _token: $('meta[name="csrf-token"]').attr('content')
        })
        .done(function(data) {
            if (data.success) {
                table.ajax.reload(null, false);
                updateUnreadCount();
                showToast('Notifikasi berhasil ditandai sebagai belum dibaca', 'success');
            }
        })
        .fail(function() {
            showToast('Terjadi kesalahan', 'error');
        });
    };

    // Mark all notifications as read
    window.markAllAsRead = function() {
        if (confirm('Tandai semua notifikasi sebagai dibaca?')) {
            $.post('/notifications/mark-all-read', {
                _token: $('meta[name="csrf-token"]').attr('content')
            })
            .done(function(data) {
                if (data.success) {
                    table.ajax.reload();
                    updateUnreadCount();
                    showToast('Semua notifikasi berhasil ditandai sebagai dibaca', 'success');
                }
            })
            .fail(function() {
                showToast('Terjadi kesalahan', 'error');
            });
        }
    };

    // Delete notification
    window.deleteNotification = function(notificationId) {
        if (confirm('Hapus notifikasi ini secara permanen?')) {
            $.ajax({
                url: `/notifications/${notificationId}`,
                method: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                }
            })
            .done(function(data) {
                if (data.success) {
                    table.ajax.reload(null, false);
                    updateUnreadCount();
                    showToast('Notifikasi berhasil dihapus', 'success');
                }
            })
            .fail(function() {
                showToast('Terjadi kesalahan', 'error');
            });
        }
    };

    // Toast notification function
    window.showToast = function(message, type = 'info') {
        const toast = $(`
            <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed"
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <i class="ti ti-${type === 'success' ? 'check-circle' : 'x-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `);

        $('body').append(toast);

        setTimeout(() => {
            toast.alert('close');
        }, 3000);
    };

    // Auto dismiss alerts
    setTimeout(function() {
        $('.alert:not(.position-fixed)').fadeOut();
    }, 5000);
});
</script>

<style>
/* DataTable Custom Styles */
.dataTables_wrapper .dataTables_length select {
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    border: 1px solid #ced4da;
    background-color: #fff;
}

.dataTables_wrapper .dataTables_filter input {
    padding: 0.375rem 0.75rem;
    border-radius: 0.375rem;
    border: 1px solid #ced4da;
    background-color: #fff;
}

.dataTables_wrapper .dataTables_info {
    color: #6c757d;
    font-size: 0.875rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.375rem 0.75rem !important;
    margin-left: 0.25rem;
    border-radius: 0.375rem !important;
    border: 1px solid #dee2e6 !important;
    background: #fff !important;
    color: #6c757d !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: #e9ecef !important;
    border-color: #adb5bd !important;
    color: #495057 !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #007bff !important;
    border-color: #007bff !important;
    color: #fff !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
    background: #f8f9fa !important;
    border-color: #dee2e6 !important;
    color: #adb5bd !important;
}

#notifications-table tbody tr:hover {
    background-color: #f8f9fa;
}

.btn-group .btn {
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

/* Filter buttons */
.dt-buttons {
    margin-bottom: 1rem;
}

.dt-buttons .btn {
    margin-right: 0.5rem;
    margin-bottom: 0.5rem;
}

/* Notification specific styles */
.badge-sm {
    font-size: 0.65em;
    padding: 0.2em 0.4em;
}

.text-wrap {
    word-wrap: break-word;
    word-break: break-word;
}

/* User info styling */
.notification-user {
    min-width: 150px;
}

/* Status badge styling */
.status-badge {
    font-weight: 500;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        text-align: center;
        margin-bottom: 1rem;
    }

    .dt-buttons {
        text-align: center;
    }

    .btn-group {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .btn-group .btn {
        margin-right: 0;
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    /* Hide email on mobile */
    .notification-user small {
        display: none;
    }
}
</style>
@endsection
