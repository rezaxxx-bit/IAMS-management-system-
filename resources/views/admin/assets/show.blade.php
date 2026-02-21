@extends('layouts.app')

@section('title', 'Detail Aset')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.assets.index') }}">Daftar Aset</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Informasi Aset: {{ $asset->name }}</h5>
        <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr><th>Kode Aset</th><td>: <strong>{{ $asset->asset_code }}</strong></td></tr>
                    <tr><th>Nama Aset</th><td>: {{ $asset->name }}</td></tr>
                    <tr><th>Kategori</th><td>: {{ $asset->category->name ?? '-' }}</td></tr>
                    <tr><th>Lokasi</th><td>: {{ $asset->location->name ?? '-' }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr><th>Status</th><td>: <span class="badge bg-info text-dark">{{ ucfirst($asset->status) }}</span></td></tr>
                    <tr><th>Ditambahkan Pada</th><td>: {{ $asset->created_at->format('d M Y H:i') }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection