@props(['item', 'module', 'routes'])

<div class="btn-group" role="group">
    <a href="{{ route($routes['show'], $item->id) }}" class="btn btn-info btn-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 38px;" title="Detail">
        <i class="bi bi-eye"></i>
    </a>

    <a href="{{ route($routes['edit'], $item->id) }}" class="btn btn-warning btn-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 38px;" title="Edit">
        <i class="bi bi-pencil"></i>
    </a>

    <form action="{{ route($routes['destroy'], $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm d-flex align-items-center justify-content-center" style="width: 40px; height: 38px;" title="Hapus">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</div>
