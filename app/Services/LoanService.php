<?php

namespace App\Services;

use App\Domain\BookFineCalculator;
use App\Domain\JournalFineCalculator;
use App\Exceptions\AlreadyReturnedException;
use App\Exceptions\LoanLimitException;
use App\Exceptions\LoanNotDeletableException;
use App\Exceptions\StockEmptyException;
use App\Interfaces\FineCalculatorInterface;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Reservation;
use App\Traits\LogsActivity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class LoanService
{
    use LogsActivity;

    private const MAX_ACTIVE_LOANS = 3;

    private int $processed = 0;

    public function __construct(private ReservationService $reservations)
    {
    }

    // Destructor: dijalankan saat objek service selesai dipakai.
    public function __destruct()
    {
        if ($this->processed > 0 && Log::getFacadeRoot()) {
            $this->logActivity("Service selesai, {$this->processed} transaksi diproses");
        }
    }

    public function borrow(Member $member, Item $item): Loan
    {
        return DB::transaction(function () use ($member, $item) {
            $item = Item::lockForUpdate()->findOrFail($item->id);
            $domain = $item->toDomain();

            $hasReady = Reservation::where('member_id', $member->id)
                ->where('item_id', $item->id)->where('status', 'ready')->exists();

            // Stok yang sudah disiapkan untuk antrean tidak boleh diambil anggota lain.
            if (! $domain->isAvailable() || (! $hasReady && $item->stock <= $this->reservations->readyCount($item))) {
                throw new StockEmptyException();
            }

            if ($member->loans()->whereNull('returned_at')->count() >= self::MAX_ACTIVE_LOANS) {
                throw new LoanLimitException();
            }

            $loan = Loan::create([
                'member_id' => $member->id,
                'item_id' => $item->id,
                'borrowed_at' => today(),
                'due_at' => today()->addDays($domain->getLoanDays()),
            ]);

            $item->decrement('stock');
            Reservation::where('member_id', $member->id)->where('item_id', $item->id)
                ->whereIn('status', ['waiting', 'ready'])->update(['status' => 'done']);
            $this->processed++;
            $this->logActivity("Peminjaman #{$loan->id} dibuat");

            return $loan;
        });
    }

    public function giveBack(Loan $loan): Loan
    {
        return DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($loan->returned_at !== null) {
                throw new AlreadyReturnedException();
            }

            $loan->update(['returned_at' => today()]);
            $loan->item->increment('stock');
            $this->reservations->promoteNext($loan->item->fresh());

            $daysLate = max(0, (int) $loan->due_at->diffInDays(today(), false));

            if ($daysLate > 0) {
                $loan->fine()->create([
                    'days_late' => $daysLate,
                    'amount' => $this->calculatorFor($loan->item)->calculate($daysLate),
                ]);
            }

            $this->processed++;
            $this->logActivity("Peminjaman #{$loan->id} dikembalikan");

            return $loan;
        });
    }

    // Riwayat hanya boleh dihapus kalau urusannya sudah selesai.
    public function delete(Loan $loan): void
    {
        if ($loan->returned_at === null || ($loan->fine && ! $loan->fine->is_paid)) {
            throw new LoanNotDeletableException();
        }

        $loan->delete();
        $this->logActivity("Peminjaman #{$loan->id} dihapus");
    }

    private function calculatorFor(Item $item): FineCalculatorInterface
    {
        return $item->type === 'book' ? new BookFineCalculator() : new JournalFineCalculator();
    }
}
