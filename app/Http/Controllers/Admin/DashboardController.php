<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\Manajer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees     = Karyawan::count();
        $totalManagers      = Manajer::count();

        $burnoutLow         = Karyawan::where('category', 'Rendah')->count();
        $burnoutMedium      = Karyawan::where('category', 'Sedang')->count();
        $burnoutHigh        = Karyawan::where('category', 'Tinggi')->count();

        $managerSuitable    = Manajer::where('category', 'Sesuai')->count();
        $managerNotSuitable = Manajer::where('category', 'Tidak Sesuai')->count();

        return view('admin.dashboard', compact('totalEmployees', 'totalManagers', 'burnoutLow', 'burnoutMedium', 'burnoutHigh', 'managerSuitable', 'managerNotSuitable'));
    }
}
