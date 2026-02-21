@extends('layouts.app')

@section('title', 'Edit Aset')

@section('content')
<div class="card">
    <div class="card-header"><h5>Edit Data Aset</h5></div>
    <div class="card-body">
        <form action="{{ route('admin.assets.update', $asset->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-3">
                <label>Nama Aset</label>
                <input type="text" name="name" class="form-control" value="{{ $asset->name }}" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="category_id" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $asset->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Lokasi</label>
                <select name="location_id" class="form-control" required>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ $asset->location_id == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="active" {{ $asset->status == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="maintenance" {{ $asset->status == 'maintenance' ? 'selected' : '' }}>Perbaikan</option>
                    <option value="broken" {{ $asset->status == 'broken' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection