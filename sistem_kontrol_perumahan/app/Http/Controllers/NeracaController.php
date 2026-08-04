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
        $startDate = $request->get('start_date', now()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $data = $service->calculateRange($startDate, $endDate);

        return Inertia::render('Finance/Neraca', [
            'neraca' => $data,
            'perTanggal' => $endDate,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
