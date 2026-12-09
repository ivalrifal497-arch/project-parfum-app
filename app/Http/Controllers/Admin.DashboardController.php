<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Perfume::count();
        $totalUser   = User::count();

        return view('admin.dashboard', compact('totalProduk', 'totalUser'));
    }
}