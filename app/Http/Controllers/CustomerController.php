<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('customer.index');
    }

    /**
     * Get data for Ajax.
     */
    public function data()
    {
        $customers = Customer::orderBy('nama', 'asc')->get();
        return response()->json($customers);
    }

    public function getCustomerData(Request $request)
    {
        // 1. Hitung total semua data di database tanpa filter
        $totalData = Customer::count();

        // 2. Siapkan query dasar
        $query = Customer::query();

        // 3. Logika Fitur Pencarian (Search)
        $searchValue = $request->input('search.value');
        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('nama', 'LIKE', "%{$searchValue}%")
                    ->orWhere('nomor_hp', 'LIKE', "%{$searchValue}%")
                    ->orWhere('alamat', 'LIKE', "%{$searchValue}%")
                    ->orWhere('keterangan', 'LIKE', "%{$searchValue}%");
            });
        }

        // 4. Hitung total data setelah difilter pencarian
        $totalFiltered = $query->count();

        // 5. Logika Pembagian Halaman (Pagination & Limit)
        $start = $request->input('start', 0);   // Indeks mulai data
        $length = $request->input('length', 10); // Jumlah data per halaman

        $customers = $query->offset($start)
            ->limit($length)
            ->get();

        // 6. Susun format JSON wajib sesuai standar DataTables
        return response()->json([
            "draw"            => intval($request->input('draw')), // Token verifikasi request
            "recordsTotal"    => intval($totalData),             // Total data asli
            "recordsFiltered" => intval($totalFiltered),         // Total data setelah filter pencarian
            "data"            => $customers                      // Array data customer
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $customer = Customer::updateOrCreate(
            ['id' => $request->customer_id],
            [
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'nomor_hp' => $request->nomor_hp,
                'keterangan' => $request->keterangan,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan.',
            'data' => $customer
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }
        return response()->json($customer);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer = Customer::find($id);
        if ($customer) {
            $customer->delete();
            return response()->json(['success' => true, 'message' => 'Data berhasil dihapus.']);
        }
        return response()->json(['success' => false, 'message' => 'Data gagal dihapus.'], 404);
    }
}
