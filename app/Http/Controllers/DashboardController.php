<?php

namespace App\Http\Controllers;
use App\Models\DashboardModel;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {
        // Mengambil data dari model
        $dashboardData = DashboardModel::getDashboardData();

        // Mengirim data ke view
        return view('admin.dashboard', $dashboardData);
    }
}


