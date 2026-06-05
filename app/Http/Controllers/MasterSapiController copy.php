<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\MasterSapi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


use Illuminate\Support\Facades\Storage;
// use App\Models\User;
// use App\Models\Kategori;
use Illuminate\Support\Str;

class MasterSapiController extends Controller
{
    //
    public function index()
    {
        // $mastersapis = MasterSapi::all();
        $mastersapis = MasterSapi::with('kategori')->get();

        confirmDelete('Hapus Data', 'Apakah anda yakin ingin menghapus data ini ?');
        return view('mastersapi.index', compact('mastersapis'));
    }

    public function form($id = null)
    {
        // $mastersapis = MasterSapi::findOrFail($id);
        // return view('mastersapi.manage', compact('mastersapis'));
        // Jika ada ID, cari datanya (untuk Edit). Jika tidak, buat object kosong (untuk Tambah).
        $mastersapi = $id ? MasterSapi::findOrFail($id) : new MasterSapi();

        $jenissapi = Kategori::all();

        // Status sapi
        $statussapilist = [
            (object) [
                'id' => 1,
                'keterangan' => 'Tersedia'
            ],
            (object) [
                'id' => 2,
                'keterangan' => 'Booking'
            ],
            (object) [
                'id' => 3,
                'keterangan' => 'Terjual'
            ],
            (object) [
                'id' => 4,
                'keterangan' => 'NonAktif'
            ],
        ];

        $data['id'] = $id;
        $data['mastersapi'] = $mastersapi;
        $data['jenissapi'] = $jenissapi;
        $data['statussapilist'] =  $statussapilist;


        return view('mastersapi/formsapi', $data);
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'kode_sapi' => [
                'required',
                Rule::unique('master_sapis', 'kode_sapi')->ignore($id),
            ],
            'deskripsi'  => 'required|max:255|min:10',
            'jenis_sapi' => 'required',
        ];

        if (!$id) {
            $rules['foto_path'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
        } else {
            $rules['foto_path'] = 'nullable|image|mimes:jpeg,png,jpg|max:2048';
        }

        $validatedData = $request->validate($rules, [
            'kode_sapi.required' => 'Kode Sapi harus diisi',
            'jenis_sapi.required'   => 'Jenis sapi harus diisi',
            'deskripsi.required' => 'Deskripsi harus diisi',
            'deskripsi.max' => 'Deskripsi max 500 karakter',
            'deskripsi.min' => 'Deskripsi min 10 karakter',
        ]);

        // 1. Susun data utama
        $updateData = [
            'kode_sapi'  => $request->kode_sapi,
            'jenis_sapi' => $request->jenis_sapi,
            'deskripsi'  => $request->deskripsi,
            'bobot'      => $request->bobot,
            'harga_jual' => $request->harga_jual,
            'status'     => $request->status,
        ];

        // 2. Handle foto
        if ($request->hasFile('foto_path')) {
            // Jika edit, hapus foto lama dari storage
            if ($id) {
                $oldData = MasterSapi::find($id);
                if ($oldData && $oldData->foto_path) {
                    Storage::disk('public')->delete($oldData->foto_path);
                }
            }
            // Simpan foto baru
            $updateData['foto_path'] = $request->file('foto_path')->store('sapi_images', 'public');
        }

        // 3. Update or Create (Pisahkan Array ID dan Array Data)
        MasterSapi::updateOrCreate(
            ['id' => $id], // Kriteria pencarian
            $updateData    // Data yang diupdate/simpan
        );

        toast()->success('Data berhasil disimpan');

        return redirect()->route('master-data.mastersapi.index');
    }

    public function destroy(String $id)
    {
        $mastersapi = MasterSapi::findOrFail($id);
        $mastersapi->delete();

        toast()->success('Data berhasil di Hapus');

        return redirect()->route('master-data.mastersapi.index');
    }

    // public function getlistsapi(Request $request)
    // {
    //     // DD($request->all());
    //     MasterSapi::with('kategori')->get();

    //     $total  = MasterSapi::get()->count();
    //     $length = intval($request['length']);
    //     $length = $length < 0 ? $total : $length;
    //     $start  = intval($request['start']);
    //     $draw   = intval($request['draw']);
    //     $search = $request['search']['value'];

    //     $output         = array();
    //     $output['data'] = array();

    //     $end = $start + $length;
    //     $end = $end > $total ? $total : $end;

    //     if ($search != '') {
    //         $query         = MasterSapi::with('kategori')->where(function ($filter) use ($search) {
    //             $filter->orWhere('kode_sapi', 'like', '%' . $search . '%');
    //             $filter->orWhere('jenis_sapi', 'like', '%' . $search . '%');
    //         })
    //             ->take($length)
    //             ->skip($start)
    //             ->get();

    //         $no = $start + 1;
    //         foreach ($query as $item) {

    //             // Format harga ke rupiah langsung di PHP
    //             $hargaFormat = 'Rp ' . number_format($item->harga_jual, 0, ',', '.');
    //             $fotoUrl = asset('storage/' . $item->foto_path);

    //             // Bungkus string HTML ke dalam variabel (Gunakan double quotes atau Heredoc agar rapi)
    //             if ($item->foto_path) {
    //                 $htmlFoto = '<img src="' . $fotoUrl . '"
    //                       class="img-thumbnail btn-preview" 
    //                       style="width: 80px; height:auto; cursor: pointer;"
    //                       alt="Foto Sapi" 
    //                       title="Klik untuk memperbesar"
    //                       data-url="' . $fotoUrl . '"
    //                       data-harga="' . $hargaFormat . '"
    //                       data-kode="' . $item->kode_sapi . '" 
    //                       data-deskripsi="' . e($item->deskripsi) . '">';
    //             } else {
    //                     $htmlFoto = '<span class="text-muted small">Tidak ada foto</span>';
    //             }


    //             $output['data'][] =
    //                 array(
    //                     $no,
    //                     $item->kode_sapi,
    //                     $item->jenis_sapi,
    //                     $item->kategori->nama_kategori,
    //                     $item->bobot,
    //                     $item->harga_jual,
    //                     $item->status,
    //                     $item->foto_path,
    //                     $item->created_at,
    //                 );
    //             $no++;
    //         }

    //         $rows          = MasterSapi::with('kategori')->where(function ($filter) use ($search) {
    //             $filter->orWhere('kode_sapi', 'like', '%' . $search . '%');
    //             $filter->orWhere('jenis_sapi', 'like', '%' . $search . '%');
    //         })->get();


    //         $output['draw']            = $draw;
    //         $output['recordsTotal']    = $output['recordsFiltered']    = $rows->count();
    //     } else {
    //         $query = MasterSapi::with('kategori')->take($length)
    //             ->skip($start)
    //             ->get();

    //         $no = $start + 1;
    //         foreach ($query as $item) {

    //         // Format harga ke rupiah langsung di PHP
    //             $hargaFormat = 'Rp ' . number_format($item->harga_jual, 0, ',', '.');
    //             $fotoUrl = asset('storage/' . $item->foto_path);

    //             // Bungkus string HTML ke dalam variabel (Gunakan double quotes atau Heredoc agar rapi)
    //             if ($item->foto_path) {
    //                 $htmlFoto = '<img src="' . $fotoUrl . '"
    //                       class="img-thumbnail btn-preview" 
    //                       style="width: 80px; height:auto; cursor: pointer;"
    //                       alt="Foto Sapi" 
    //                       title="Klik untuk memperbesar"
    //                       data-url="' . $fotoUrl . '"
    //                       data-harga="' . $hargaFormat . '"
    //                       data-kode="' . $item->kode_sapi . '" 
    //                       data-deskripsi="' . e($item->deskripsi) . '">';
    //             } else {
    //                     $htmlFoto = '<span class="text-muted small">Tidak ada foto</span>';
    //             }
                

    //             $output['data'][] =
    //                 array(
    //                     $no,
    //                     $item->kode_sapi,
    //                     $item->jenis_sapi,
    //                     $item->kategori->nama_kategori,
    //                     $item->bobot,
    //                     $item->harga_jual,
    //                     $item->status,
    //                     $item->foto_path,
    //                     $item->created_at,
    //                 );
    //                 $no++;
    //         }
    //         $output['draw']            = $draw;
    //         $output['recordsTotal']    = $total;
    //         $output['recordsFiltered']  = $total;
    //     }

    //     return response()->json($output);
    // }

    public function getlistsapi(Request $request)
{
    // 1. Ambil parameter DataTables dengan aman
    $length = intval($request->input('length', 10));
    $start  = intval($request->input('start', 0));
    $draw   = intval($request->input('draw', 1));
    $search = $request->input('search.value');

    // 2. Hitung total seluruh data asli di database
    $totalData = MasterSapi::count();

    // 3. Bangun query dasar menggunakan 'when' (Fitur modern Laravel)
    $query = MasterSapi::with('kategori');

    // Jika user mengetik sesuatu di kolom pencarian
    $query->when($search, function ($q, $search) {
        $q->where(function ($filter) use ($search) {
            $filter->where('kode_sapi', 'like', '%' . $search . '%')
                   ->orWhere('jenis_sapi', 'like', '%' . $search . '%');
        });
    });

    // 4. Hitung total data setelah difilter pencarian
    $totalFiltered = $query->count();

    // 5. Ambil data dengan batasan halaman (Pagination)
    // Jika length -1 (artinya 'All'), ambil semua data tanpa limit
    $limit = $length < 0 ? $totalData : $length;
    $sapiList = $query->skip($start)->take($limit)->get();

    // 6. Susun array DATA persis sesuai indeks row[x] di JavaScript Anda
    $dataOutput = [];
    $no = $start + 1;

    foreach ($sapiList as $item) {
        $dataOutput[] = [
            $no,                                         // row[0] = Nomor Urut
            $item->kode_sapi,                            // row[1] = Kode Sapi
            $item->jenis_sapi,                           // row[2] = Jenis Sapi
            $item->kategori->nama_kategori ?? '-',       // row[3] = Kategori Sapi
            $item->bobot,                                // row[4] = Bobot
            $item->harga_jual,                           // row[5] = Harga Jual Mentah (Dipakai kalkulasi JavaScript)
            $item->status,                               // row[6] = Status (Booking/Terjual/Ready)
            $item->foto_path,                            // row[7] = Hanya teks path file (Akan diolah jadi HTML oleh JS targets: 7)
            $item->id,                                   // row[8] = ID Sapi ASLI (Untuk Tombol Aksi edit/hapus di targets: 8)
            $item->deskripsi ?? '',                      // row[9] = Deskripsi (Dipakai oleh atribut data-deskripsi JS)
        ];
        $no++;
    }

    // 7. Kembalikan response JSON standar DataTables
    return response()->json([
        "draw"            => $draw,
        "recordsTotal"    => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data"            => $dataOutput
    ]);
}

}
