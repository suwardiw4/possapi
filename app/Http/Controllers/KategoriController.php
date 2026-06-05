<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
// use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        confirmDelete('Hapus Data', 'Apakah anda yakin ingin menghapus data ini ?');
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $request->validate([
            'nama_kategori' => [
                'required',
                // Jika $id null (proses add), ignore() akan diabaikan secara otomatis oleh Laravel
                Rule::unique('kategoris', 'nama_kategori')->ignore($id),
            ],
            'deskripsi' => 'required|max:255|min:10'
        ], [
            'nama_kategori.required' => 'Nama Kategori harus diisi',
            'nama_kategori.unique'   => 'Nama Kategori sudah ada',
            'deskripsi.required'     => 'Deskripsi harus diisi',
            'deskripsi.max'          => 'Deskripsi max 255 karakter',
            'deskripsi.min'          => 'Deskripsi min 10 karakter',
        ]);

        Kategori::updateOrCreate(
            ['id' => $id],
            [
                'nama_kategori' => $request->nama_kategori,
                'slug'          => Str::slug($request->nama_kategori),
                'deskripsi'     => $request->deskripsi,
            ]
        );

        toast()->success('Data berhasil di simpan');

        return redirect()->route('master-data.kategori.index');

        //  dd($request->all());

        // dibawah ini tidak jalan
        // $request->validate([
        //     'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $id,
        //     'deskripsi' => 'required|max:100|min:10'
        // ], [
        //     'nama_kategori.required' => 'Nama Kategori harus diisi',
        //     'nama_kategori.unique'   => 'Nama Kategori sudah ada',
        //     'deskripsi.required' => 'Deskripsi harus diisi',
        //     'deskripsi.max' => 'Deskripsi max 100 karakter',
        //     'deskripsi.min' => 'Deskripsi min 10 karakter',
        // ]);
    }

    public function destroy(String $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        toast()->success('Data berhasil di Hapus');

        return redirect()->route('master-data.kategori.index');
    }
}
