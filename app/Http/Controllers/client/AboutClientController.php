<?php

namespace App\Http\Controllers\client;

use App\Models\AboutPage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutClientController extends Controller
    {
        /**
         * Display the about page for clients
         */
        public function index()
        {
            // Ambil data about page yang aktif
            $about = AboutPage::active();

            // Jika tidak ada data, gunakan default
            if (!$about) {
                $about = AboutPage::getDefault();
            }

            return view('client.about.about', compact('about'));
        }
    }
