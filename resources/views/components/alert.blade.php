@props(['message' => null])

<div class="alert alert-{{ $type }} text-bg-{{ $type }} alert-dismissible fade show d-flex align-items-center" role="alert">
    <button type="button" class="btn-close {{ $type !== 'light' ? 'btn-close-white' : '' }}" data-bs-dismiss="alert" aria-label="Close"></button>
    <iconify-icon icon="{{ $icon }}" class="fs-20 me-1"></iconify-icon>
    <div class="lh-1">
        <strong>{{ $title }} - </strong>

        {{-- Pesan langsung --}}
        @if ($message)
            {{ $message }}
        @endif

        {{-- Validasi error list --}}
        @if ($type === 'warning' && $errors->any())
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
