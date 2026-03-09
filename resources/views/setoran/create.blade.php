@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h2 class="mb-4">➕ Tambah Setoran Baru</h2>
            <form action="{{ url('setoran') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Tiket</label>
                        <input type="text" name="kode_tiket" class="form-control" required placeholder="TKT-2024-XXXX">
                        @error('kode_tiket') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Pengirim</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Jenis Sampah</label>
                        <select name="jenis_sampah" class="form-select" required>
                            <option value="Plastik">Plastik</option>
                            <option value="Kertas">Kertas</option>
                            <option value="Logam">Logam</option>
                            <option value="Kaca">Kaca</option>
                            <option value="Organik">Organik</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Berat (kg)</label>
                        <input type="number" step="0.01" name="berat" class="form-control" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Keterangan (Opsional)</label>
                    <textarea name="keterangan" class="form-control" rows="3"></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Simpan Setoran</button>
                    <a href="{{ url('dashboard') }}" class="btn btn-outline-secondary px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
