@auth
<div class="topbar-item">
    <div class="dropdown">
        <button class="topbar-link btn btn-outline-primary btn-icon dropdown-toggle drop-arrow-none"
                data-bs-toggle="dropdown"
                data-bs-offset="0,24"
                type="button"
                data-bs-auto-close="outside"
                aria-haspopup="false"
                aria-expanded="false">
            <i class="ti ti-bell animate-ring fs-22"></i>
            @if(auth()->user()->unreadNotifications->count() > 0)
                <span class="noti-icon-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
            @endif
        </button>

        <div class="dropdown-menu p-0 dropdown-menu-end dropdown-menu-lg" style="min-height: 300px;">
            <div class="p-3 border-bottom border-dashed">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="m-0 fs-16 fw-semibold">Notifikasi</h6>
                    </div>
                    <div class="col-auto">
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="markAllAsRead()">
                                Tandai Semua Dibaca
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="position-relative z-2 rounded-0" style="max-height: 300px;" data-simplebar>
                @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                    <div class="dropdown-item notification-item py-2 text-wrap {{ $notification->read_at ? '' : 'active' }}"
                         id="notification-{{ $notification->id }}">
                        <span class="d-flex align-items-center">
                            <span class="me-3 position-relative flex-shrink-0">
                                <div class="avatar-md rounded-circle bg-light d-flex align-items-center justify-content-center">
                                    @if(isset($notification->data['type']))
                                        @switch($notification->data['type'])
                                            @case('pendaftaran')
                                                <i class="ti ti-user-plus text-info fs-20"></i>
                                                @break
                                            @case('disetujui')
                                                <i class="ti ti-check text-success fs-20"></i>
                                                @break
                                            @case('ditolak')
                                                <i class="ti ti-x text-danger fs-20"></i>
                                                @break
                                            @case('jadwal_ulang')
                                                <i class="ti ti-calendar text-warning fs-20"></i>
                                                @break
                                            @default
                                                <i class="ti ti-bell text-primary fs-20"></i>
                                        @endswitch
                                    @else
                                        <i class="ti ti-bell text-primary fs-20"></i>
                                    @endif
                                </div>
                                @if(!$notification->read_at)
                                    <span class="position-absolute rounded-pill bg-danger notification-badge" style="top: 0; right: 0; width: 8px; height: 8px;">
                                        <span class="visually-hidden">unread</span>
                                    </span>
                                @endif
                            </span>
                            <span class="flex-grow-1 text-muted">
                                <span class="fw-medium text-body">
                                    {{ $notification->data['message'] ?? 'Notifikasi baru' }}
                                </span>
                                <br />
                                <span class="fs-12">{{ $notification->created_at->diffForHumans() }}</span>
                            </span>
                            <span class="notification-item-close">
                                <button type="button"
                                        class="btn btn-ghost-primary rounded-circle btn-sm btn-icon"
                                        onclick="markAsRead('{{ $notification->id }}')"
                                        title="Tandai sebagai dibaca">
                                    <i class="ti ti-check fs-16"></i>
                                </button>
                            </span>
                        </span>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="ti ti-bell-off fs-48 text-muted"></i>
                        <p class="text-muted mt-2">Tidak ada notifikasi baru</p>
                    </div>
                @endforelse
            </div>

            <!-- View All -->
            <a href="{{ route('notifications.index') }}"
               class="dropdown-item notification-item text-center text-reset text-decoration-underline link-offset-2 fw-bold notify-item border-top border-light py-2">
                Lihat Semua Notifikasi
            </a>
        </div>
    </div>
</div>

<script>
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notificationElement = document.getElementById(`notification-${notificationId}`);
            if (notificationElement) {
                notificationElement.remove();
            }
            // Update badge count
            updateNotificationBadge();
        }
    })
    .catch(error => console.error('Error:', error));
}

function markAllAsRead() {
    fetch('/notifications/mark-all-read', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateNotificationBadge() {
    fetch('/notifications/unread-count')
    .then(response => response.json())
    .then(data => {
        const badge = document.querySelector('.noti-icon-badge');
        if (data.count > 0) {
            if (badge) {
                badge.textContent = data.count;
            } else {
                // Create badge if it doesn't exist
                const bellIcon = document.querySelector('.ti-bell').parentElement;
                const newBadge = document.createElement('span');
                newBadge.className = 'noti-icon-badge bg-danger';
                newBadge.textContent = data.count;
                bellIcon.appendChild(newBadge);
            }
        } else {
            if (badge) {
                badge.remove();
            }
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endauth
