<?php

namespace App\Services;

use App\Models\Fine;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Member;

class ReportService
{
    public function summary(): array
    {
        return [
            'Total koleksi' => Item::count(),
            'Total anggota' => Member::count(),
            'Sedang dipinjam' => Loan::whereNull('returned_at')->count(),
            'Terlambat' => Loan::whereNull('returned_at')->whereDate('due_at', '<', today())->count(),
            'Denda belum lunas' => 'Rp' . number_format(Fine::where('is_paid', false)->sum('amount'), 0, ',', '.'),
        ];
    }

    public function loansBetween(string $from, string $to)
    {
        return Loan::with(['member', 'item', 'fine'])
            ->whereDate('borrowed_at', '>=', $from)
            ->whereDate('borrowed_at', '<=', $to)
            ->orderBy('borrowed_at')
            ->get();
    }
}
