<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports)
    {
    }

    public function dashboard(Request $request)
    {
        return view('dashboard', [
            'summary' => $request->user()->isAdmin() ? $this->reports->summary() : [],
        ]);
    }

    public function index(Request $request)
    {
        $data = $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $from = $data['from'] ?? today()->startOfMonth()->toDateString();
        $to = $data['to'] ?? today()->toDateString();

        return view('report', [
            'loans' => $this->reports->loansBetween($from, $to),
            'from' => $from,
            'to' => $to,
        ]);
    }
}
