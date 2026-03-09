<?php

namespace App\Http\Controllers;

use App\Models\SetoranSampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetoranController extends Controller
{
    /** --- WEB METHODS (Blade) --- **/

    public function index()
    {
        // Admin bisa melihat semua, warga cuma bisa lihat punya mereka (berdasarkan nama atau filter lain jika ada)
        // Namun karena tabel aslinya tidak punya user_id, kita tampilkan semua saja dulu atau bisa difilter.
        // Untuk "Admin System" biasanya admin melihat semua.
        $data = SetoranSampah::orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('data'));
    }

    public function create()
    {
        return view('setoran.create');
    }

    public function storeWeb(Request $request)
    {
        $request->validate([
            'kode_tiket' => 'required|unique:setoran_sampah',
            'nama' => 'required',
            'jenis_sampah' => 'required',
            'berat' => 'required|numeric',
        ]);

        SetoranSampah::create($request->all() + ['status' => 'Menunggu']);
        return redirect('dashboard')->with('success', 'Setoran berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $setoran = SetoranSampah::findOrFail($id);
        return view('setoran.edit', compact('setoran'));
    }

    public function updateWeb(Request $request, $id)
    {
        $setoran = SetoranSampah::findOrFail($id);
        
        $request->validate([
            'nama' => 'required',
            'jenis_sampah' => 'required',
            'berat' => 'required|numeric',
            'status' => 'required|in:Menunggu,Diproses,Selesai,Ditolak',
        ]);

        $setoran->update($request->all());
        return redirect('dashboard')->with('success', 'Setoran berhasil diperbarui!');
    }

    public function destroyWeb($id)
    {
        SetoranSampah::findOrFail($id)->delete();
        return back()->with('success', 'Setoran berhasil dihapus!');
    }

    /** --- API METHODS (REST) --- **/

    public function apiIndex()
    {
        return response()->json(['success' => true, 'data' => SetoranSampah::all()]);
    }

    public function apiStore(Request $request)
    {
        $s = SetoranSampah::create($request->all());
        return response()->json(['success' => true, 'data' => $s], 201);
    }

    public function apiUpdate(Request $request, $id)
    {
        $setoran = SetoranSampah::find($id);
        if (!$setoran) return response()->json(['success' => false, 'message' => 'Not found'], 404);
        $setoran->update($request->all());
        return response()->json(['success' => true, 'data' => $setoran]);
    }

    public function apiDestroy($id)
    {
        SetoranSampah::destroy($id);
        return response()->json(['success' => true, 'message' => 'Deleted']);
    }
}
