@props(['tipe'])

@php
    use App\Models\SyaratAdministratif;
    $syaratList = SyaratAdministratif::where('tipe', $tipe)
        ->where('aktif', true)
        ->orderBy('urutan')
        ->get();
@endphp

<!-- Modal -->
<div class="modal fade" id="modalSyarat{{ ucfirst($tipe) }}" tabindex="-1" aria-labelledby="syaratLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Persyaratan {{ ucfirst($tipe) }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ol>
          @forelse ($syaratList as $item)
            <li>{{ $item->isi_syarat }} {!! $item->is_wajib ? '<strong class="text-danger">(Wajib)</strong>' : '' !!}</li>
          @empty
            <li>Tidak ada persyaratan yang terdaftar.</li>
          @endforelse
        </ol>
      </div>
    </div>
  </div>
</div>
