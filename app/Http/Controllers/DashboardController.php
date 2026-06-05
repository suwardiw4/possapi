<?php

namespace App\Http\Controllers;

use App\Models\MasterSapi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
        // return view('dashboard.index');

        $totalTersedia = MasterSapi::where('status', 'Tersedia')->count();
        $totalTerjual = MasterSapi::where('status', 'Terjual')->count();
        $totalDipesan = MasterSapi::where('status', 'Booking')->count();
        $totalNonAktif = MasterSapi::where('status', 'NonAktif')->count();

        $totalSemua = $totalTersedia + $totalTerjual +  $totalDipesan + $totalNonAktif;

        return view('dashboard.index', compact('totalTersedia', 'totalTerjual', 'totalDipesan','totalSemua','totalNonAktif'));

    }
}
