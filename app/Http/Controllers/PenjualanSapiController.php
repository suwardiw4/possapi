<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MasterSapi;

class PenjualanSapiController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil keyword pencarian dari input text form
        $search = $request->input('search');

        // 2. Query data MasterSapi dengan filter kondisional
        $mastersapis = MasterSapi::with('kategori')
            ->where('status', '=', 'Tersedia')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('kode_sapi', 'like', "%{$search}%")
                        ->orWhere('jenis_sapi', 'like', "%{$search}%")
                        ->orWhereHas('kategori', function ($queryKategori) use ($search) {
                            $queryKategori->where('nama_kategori', 'like', "%{$search}%"); // Sesuaikan 'nama_kategori'
                        });
                });
            })
            ->paginate(10)
            ->withQueryString(); // Tambahkan ini langsung di Controller

        // 3. Kembalikan ke halaman View
        return view('penjualan-sapi.index', compact('mastersapis'));
    }

    public function update(Request $request)
    {
        // 1. Cari data berdasarkan ID
        $id = $request->id;
        $sapi = MasterSapi::find($id);

        if (!$sapi) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // 2. Update data
        $sapi->status = 'Terjual'; // Contoh update kolom status
        // $sapi->fill($request->all()); // Atau update semua input sekaligus
        $sapi->save();

        // 3. Kembalikan response JSON yang bersih
        return response()->json([
            'message' => 'Data berhasil diupdate!',
            'data' => $sapi
        ]);
    }
}
