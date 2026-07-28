<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia; // Pastikan Inertia di-import

class FinanceController extends Controller
{
    /**
     * Menampilkan halaman Laporan Laba Rugi
     */
    public function labaRugi()
    {
        // Path render mengikuti struktur folder di resources/js/Pages/
        return Inertia::render('Finance/Spj/LabaRugi');
    }
}