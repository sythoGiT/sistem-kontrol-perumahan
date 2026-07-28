<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\NeracaService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NeracaController extends Controller
{
    /**
     * Display the neraca (balance sheet) page.
     */
    public function index(Request $request, NeracaService $service)
    {
        $perTanggal = $request->get('per_tanggal', now()->format('Y-m-d'));
        $data = $service->calculate($perTanggal);

        return Inertia::render('Finance/Neraca', [
            'neraca' => $data,
            'perTanggal' => $perTanggal,
        ]);
    }
}
