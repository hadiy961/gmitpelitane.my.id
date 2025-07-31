@extends('layout.app')

@section('title', 'Edit Pendaftaran Sidi')
@section('page-title', 'Edit Pendaftaran Peneguhan Sidi')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('dashboard.peneguhan-sidi.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('dashboard.peneguhan_sidi.form')
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('dashboard.peneguhan-sidi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
