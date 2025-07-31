@props(['module', 'routes'])

<script>
    let current{{ ucfirst($module) }}Id;
    const routes = @json($routes);

    $(document).ready(function () {
        // Set minimum date to tomorrow
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        $('#tanggal_{{ $module }}, #tanggal_{{ $module }}_update').attr('min', minDate);
    });

    // Approve Functions
    function approve{{ ucfirst($module) }}(id) {
        current{{ ucfirst($module) }}Id = id;
        $('#approveModal').modal('show');
    }

    $('#approveForm').on('submit', function(e) {
        e.preventDefault();

        const url = routes.approve.replace(':id', current{{ ucfirst($module) }}Id);
        $.ajax({
            url: url,
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#approveModal').modal('hide');
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors;
                let errorMessage = 'Terjadi kesalahan:';
                if (errors) {
                    for (let field in errors) {
                        errorMessage += `\n- ${errors[field][0]}`;
                    }
                } else {
                    errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan tidak terduga';
                }
                Swal.fire('Error!', errorMessage, 'error');
            }
        });
    });

    // Reject Functions
    function reject{{ ucfirst($module) }}(id) {
        current{{ ucfirst($module) }}Id = id;
        $('#rejectModal').modal('show');
    }

    $('#rejectForm').on('submit', function(e) {
        e.preventDefault();

        const url = routes.reject.replace(':id', current{{ ucfirst($module) }}Id);
        $.ajax({
            url: url,
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#rejectModal').modal('hide');
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors;
                let errorMessage = 'Terjadi kesalahan:';
                if (errors) {
                    for (let field in errors) {
                        errorMessage += `\n- ${errors[field][0]}`;
                    }
                } else {
                    errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan tidak terduga';
                }
                Swal.fire('Error!', errorMessage, 'error');
            }
        });
    });

    // Update Schedule Functions
    function updateSchedule(id) {
        current{{ ucfirst($module) }}Id = id;
        $('#scheduleModal').modal('show');
    }

    $('#scheduleForm').on('submit', function(e) {
        e.preventDefault();

        const url = routes.updateSchedule ? routes.updateSchedule.replace(':id', current{{ ucfirst($module) }}Id) : '';
        if (!url) {
            console.error('Update schedule route not provided');
            return;
        }

        $.ajax({
            url: url,
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#scheduleModal').modal('hide');
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors;
                let errorMessage = 'Terjadi kesalahan:';
                if (errors) {
                    for (let field in errors) {
                        errorMessage += `\n- ${errors[field][0]}`;
                    }
                } else {
                    errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan tidak terduga';
                }
                Swal.fire('Error!', errorMessage, 'error');
            }
        });
    });

    // Mark as Completed
    function markCompleted(id) {
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Tandai {{ $module }} ini sebagai selesai?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, selesai!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const url = routes.markCompleted ? routes.markCompleted.replace(':id', id) : '';
                if (!url) {
                    console.error('Mark completed route not provided');
                    return;
                }

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Berhasil!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Terjadi kesalahan saat memproses permintaan', 'error');
                    }
                });
            }
        });
    }
</script>
