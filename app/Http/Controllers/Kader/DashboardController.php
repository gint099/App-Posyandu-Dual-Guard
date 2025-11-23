<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use App\Models\Lansia;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBalita = Balita::count();
        $totalLansia = Lansia::count();

        return view('kader.dashboard', compact('totalBalita', 'totalLansia'));
    }
}
