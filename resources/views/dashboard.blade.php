@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>📊 Riwayat Setoran Sampah</h3>
            <a href="{{ url('setoran/create') }}" class="btn btn-primary">+ Tambah Setoran</a>
        </div>
        
        <div class="card p-0 overflow-hidden">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tiket</th>
                        <th>Nama Pengirim</th>
                        <th>Jenis Sampah</th>
                        <th>Berat (kg)</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td class="fw-bold">{{ $item->kode_tiket }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->jenis_sampah }}</td>
                        <td>{{ $item->berat }} kg</td>
                        <td>
                            <span class="badge bg-{{ $item->status == 'Selesai' ? 'success' : ($item->status == 'Diproses' ? 'primary' : 'warning') }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ url('setoran/'.$item->id.'/edit') }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ url('setoran/'.$item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">Belum ada riwayat setoran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
