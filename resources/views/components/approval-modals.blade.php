@props(['module', 'routes'])

<!-- Modal Approve -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel">Setujui Permohonan {{ ucfirst($module) }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="approveForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal_{{ $module }}" class="form-label">
                            Tanggal {{ ucfirst($module) }} <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="tanggal_{{ $module }}" name="tanggal_{{ $module }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="catatan_admin_approve" class="form-label">Catatan Admin</label>
                        <textarea class="form-control" id="catatan_admin_approve" name="catatan_admin" rows="3" placeholder="Masukkan catatan jika diperlukan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Setujui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Reject -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Tolak Permohonan {{ ucfirst($module) }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rejectForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="catatan_admin_reject" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="catatan_admin_reject" name="catatan_admin" rows="4" placeholder="Masukkan alasan penolakan..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Update Schedule -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="scheduleModalLabel">Ubah Jadwal {{ ucfirst($module) }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="scheduleForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal_{{ $module }}_update" class="form-label">
                            Tanggal {{ ucfirst($module) }} Baru <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="tanggal_{{ $module }}_update" name="tanggal_{{ $module }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="catatan_admin_schedule" class="form-label">Catatan Admin</label>
                        <textarea class="form-control" id="catatan_admin_schedule" name="catatan_admin" rows="3" placeholder="Masukkan catatan perubahan jadwal..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Ubah Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>
