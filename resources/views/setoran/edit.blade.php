@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h2 class="mb-4">✏️ Edit Setoran Sampah</h2>
            <form action="{{ url('setoran/'.$setoran->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Tiket</label>
                        <input type="text" class="form-control" value="{{ $setoran->kode_tiket }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Pengirim</label>
                        <input type="text" name="nama" class="form-control" value="{{ $setoran->nama }}" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Jenis Sampah</label>
                        <select name="jenis_sampah" class="form-select" required>
                            <option value="Plastik" {{ $setoran->jenis_sampah == 'Plastik' ? 'selected' : '' }}>Plastik</option>
                            <option value="Kertas" {{ $setoran->jenis_sampah == 'Kertas' ? 'selected' : '' }}>Kertas</option>
                            <option value="Logam" {{ $setoran->jenis_sampah == 'Logam' ? 'selected' : '' }}>Logam</option>
                            <option value="Kaca" {{ $setoran->jenis_sampah == 'Kaca' ? 'selected' : '' }}>Kaca</option>
                            <option value="Organik" {{ $setoran->jenis_sampah == 'Organik' ? 'selected' : '' }}>Organik</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Berat (kg)</label>
                        <input type="number" step="0.01" name="berat" class="form-control" value="{{ $setoran->berat }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required {{ Auth::user()->role !== 'admin' ? 'disabled' : '' }}>
                            <option value="Menunggu" {{ $setoran->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="Diproses" {{ $setoran->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Selesai" {{ $setoran->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Ditolak" {{ $setoran->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Keterangan (Opsional)</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ $setoran->keterangan }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                    <a href="{{ url('dashboard') }}" class="btn btn-outline-secondary px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
