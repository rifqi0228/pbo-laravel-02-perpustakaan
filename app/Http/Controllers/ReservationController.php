<?php

namespace App\Http\Controllers;

use App\Exceptions\LoanException;
use App\Models\Item;
use App\Models\Member;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $service)
    {
    }

    public function index()
    {
        return view('reservations', [
            'reservations' => Reservation::with(['member', 'item'])
                ->whereIn('status', ['waiting', 'ready'])->oldest('id')->get(),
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
            $this->service->reserve(Member::findOrFail($data['member_id']), Item::findOrFail($data['item_id']));
        } catch (LoanException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Masuk antrean.');
    }

    public function destroy(Reservation $reservation)
    {
        $this->service->cancel($reservation);

        return back()->with('success', 'Reservasi dibatalkan.');
    }
}
