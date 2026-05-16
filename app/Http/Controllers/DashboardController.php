<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function permission()
    {
        return view('admin.permission');
    }

    public function dataSiswa()
    {
        return view('admin.data_siswa');
    }

    public function dataGuru()
    {
        return view('admin.data_guru');
    }
}
