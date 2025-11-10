<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectAdminController extends Controller
{
    public function project()
    {
        // Menampilkan halaman admin Project
        return view('admin.project');
    }
}
