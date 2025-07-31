<div class="row">
    <!-- Pilihan User untuk Admin -->
    @if(isset($users))
    <div class="col-md-12 mb-3">
        <label for="user_id" class="form-label">Pilih User <span class="text-danger">*</span></label>
        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
            <option value="">-- Pilih User --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}"
                        data-name="{{ $user->name }}"
                        data-phone="{{ $user->phone }}"
                        data-birth-date="{{ $user->birth_date ? $user->birth_date->format('Y-m-d') : '' }}"
                        data-birth-place="{{ $user->birth_place }}"
                        data-gender="{{ $user->gender }}"
                        {{ old('user_id', $data->user_id ?? '') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
        @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <small class="text-muted">Pilih user yang akan didaftarkan untuk baptisan kudus.</small>
    </div>
    @endif

    <div class="col-md-6 mb-3">
        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
            value="{{ old('nama_lengkap', $data->nama_lengkap ?? '') }}" readonly>
        @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror"
            value="{{ old('tempat_lahir', $data->tempat_lahir ?? '') }}" readonly>
        @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
            value="{{ old('tanggal_lahir', $data->tanggal_lahir ?? '') }}" readonly>
        @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
        <select id="jenis_kelamin_display" class="form-select @error('jenis_kelamin') is-invalid @enderror" disabled style="background-color: #e9ecef;">
            <option value="">-- Pilih --</option>
            <option value="L" {{ old('jenis_kelamin', $data->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('jenis_kelamin', $data->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
        <input type="hidden" name="jenis_kelamin" id="jenis_kelamin" value="{{ old('jenis_kelamin', $data->jenis_kelamin ?? '') }}">
        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="nama_orang_tua" class="form-label">Nama Orang Tua</label>
        <input type="text" name="nama_orang_tua" class="form-control @error('nama_orang_tua') is-invalid @enderror"
            value="{{ old('nama_orang_tua', $data->nama_orang_tua ?? '') }}">
        @error('nama_orang_tua') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="nama_saksi" class="form-label">Nama Saksi Baptisan</label>
        <input type="text" name="nama_saksi" class="form-control @error('nama_saksi') is-invalid @enderror"
            value="{{ old('nama_saksi', $data->nama_saksi ?? '') }}">
        @error('nama_saksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="no_hp" class="form-label">No. HP (Opsional)</label>
        <input type="text" name="no_hp" id="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
            value="{{ old('no_hp', $data->no_hp ?? '') }}" placeholder="contoh: 0812345678" readonly>
        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label for="dokumen_pdf" class="form-label">Unggah Dokumen PDF (jika ada)</label>
        <input type="file" name="dokumen_pdf" accept=".pdf" class="form-control @error('dokumen_pdf') is-invalid @enderror">
        @error('dokumen_pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror

        @if (!empty($data->dokumen_pdf_path ?? ''))
            <small class="d-block mt-1">
                <a href="{{ asset('storage/' . $data->dokumen_pdf_path) }}" target="_blank">Lihat Dokumen Sebelumnya</a>
            </small>
        @endif
    </div>
</div>

@if(isset($users))
<script>
document.addEventListener('DOMContentLoaded', function() {
    const userSelect = document.getElementById('user_id');
    const namaLengkap = document.getElementById('nama_lengkap');
    const tempatLahir = document.getElementById('tempat_lahir');
    const tanggalLahir = document.getElementById('tanggal_lahir');
    const jenisKelamin = document.getElementById('jenis_kelamin'); // Hidden input
    const jenisKelaminDisplay = document.getElementById('jenis_kelamin_display'); // Display select
    const noHp = document.getElementById('no_hp');

    userSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];

        if (this.value) {
            // Isi form dengan data user
            namaLengkap.value = selectedOption.getAttribute('data-name') || '';
            tempatLahir.value = selectedOption.getAttribute('data-birth-place') || '';
            tanggalLahir.value = selectedOption.getAttribute('data-birth-date') || '';

            // Update both hidden input and display select
            const genderValue = selectedOption.getAttribute('data-gender') || '';
            jenisKelamin.value = genderValue;
            jenisKelaminDisplay.value = genderValue;

            noHp.value = selectedOption.getAttribute('data-phone') || '';
        } else {
            // Kosongkan form jika tidak ada user dipilih
            namaLengkap.value = '';
            tempatLahir.value = '';
            tanggalLahir.value = '';
            jenisKelamin.value = '';
            jenisKelaminDisplay.value = '';
            noHp.value = '';
        }
    });

    // Trigger change event untuk mengisi data saat halaman dimuat jika ada user yang sudah dipilih
    if (userSelect.value) {
        userSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endif
