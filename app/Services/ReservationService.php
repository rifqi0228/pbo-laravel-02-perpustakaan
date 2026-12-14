<?php

namespace App\Services;

use App\Exceptions\ReservationException;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Reservation;
use App\Traits\LogsActivity;

class ReservationService
{
    use LogsActivity;

    public function reserve(Member $member, Item $item): Reservation
    {
        if ($item->stock > $this->readyCount($item)) {
            throw new ReservationException('Stok masih tersedia, langsung pinjam saja.');
        }

        $same = ['member_id' => $member->id, 'item_id' => $item->id];

        if (Reservation::where($same)->whereIn('status', ['waiting', 'ready'])->exists()) {
            throw new ReservationException('Anggota sudah masuk antrean koleksi ini.');
        }

        if (Loan::where($same)->whereNull('returned_at')->exists()) {
            throw new ReservationException('Anggota sedang meminjam koleksi ini.');
        }

        $reservation = Reservation::create($same + ['status' => 'waiting']);
        $this->logActivity("Reservasi #{$reservation->id} dibuat");

        return $reservation;
    }

    public function cancel(Reservation $reservation): void
    {
        $reservation->update(['status' => 'cancelled']);
        $this->promoteNext($reservation->item->fresh());
    }

    public function promoteNext(Item $item): void
    {
        if ($item->stock <= $this->readyCount($item)) {
            return;
        }

        Reservation::where('item_id', $item->id)
            ->where('status', 'waiting')
            ->oldest('id')
            ->first()
            ?->update(['status' => 'ready']);
    }

    public function readyCount(Item $item): int
    {
        return Reservation::where('item_id', $item->id)->where('status', 'ready')->count();
    }
}
