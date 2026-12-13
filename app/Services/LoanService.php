<?php

namespace App\Services;

use App\Domain\BookFineCalculator;
use App\Domain\JournalFineCalculator;
use App\Exceptions\AlreadyReturnedException;
use App\Exceptions\LoanLimitException;
use App\Exceptions\StockEmptyException;
use App\Interfaces\FineCalculatorInterface;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Member;
use App\Traits\LogsActivity;
use Illuminate\Support\Facades\DB;

final class LoanService
{
    use LogsActivity;

    private const MAX_ACTIVE_LOANS = 3;

    public function borrow(Member $member, Item $item): Loan
    {
        return DB::transaction(function () use ($member, $item) {
            $item = Item::lockForUpdate()->findOrFail($item->id);
            $domain = $item->toDomain();

            if (! $domain->isAvailable()) {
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

            $daysLate = max(0, (int) $loan->due_at->diffInDays(today(), false));

            if ($daysLate > 0) {
                $loan->fine()->create([
                    'days_late' => $daysLate,
                    'amount' => $this->calculatorFor($loan->item)->calculate($daysLate),
                ]);
            }

            $this->logActivity("Peminjaman #{$loan->id} dikembalikan");

            return $loan;
        });
    }

    private function calculatorFor(Item $item): FineCalculatorInterface
    {
        return $item->type === 'book' ? new BookFineCalculator() : new JournalFineCalculator();
    }
}
