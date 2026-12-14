<?php

namespace App\Http\Controllers;

use App\Exceptions\LoanException;
use App\Models\Fine;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Member;
use App\Services\LoanService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function __construct(private LoanService $service)
    {
    }

    public function index(Request $request)
    {
        $loans = Loan::with(['member', 'item', 'fine'])
            ->when($request->status === 'active', fn ($query) => $query->whereNull('returned_at'))
            ->when($request->status === 'returned', fn ($query) => $query->whereNotNull('returned_at'))
            ->latest('id')->paginate(10)->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'members' => Member::orderBy('name')->get(),
            'items' => Item::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => 'required|exists:members,id',
            'item_id' => 'required|exists:items,id',
        ]);

        try {
            $this->service->borrow(Member::findOrFail($data['member_id']), Item::findOrFail($data['item_id']));
        } catch (LoanException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Peminjaman dicatat.');
    }

    public function giveBack(Loan $loan)
    {
        try {
            $this->service->giveBack($loan);
        } catch (LoanException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Koleksi dikembalikan.');
    }

    public function destroy(Loan $loan)
    {
        try {
            $this->service->delete($loan);
        } catch (LoanException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Riwayat peminjaman dihapus.');
    }

    public function pay(Fine $fine)
    {
        $fine->update(['is_paid' => true]);

        return back()->with('success', 'Denda lunas.');
    }
}
