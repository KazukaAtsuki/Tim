<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceAdminController extends Controller
{
    public function service()
    {
        // Menampilkan halaman admin service
        return view('admin.service');
    }
}
