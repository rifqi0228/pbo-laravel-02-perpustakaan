<?php

namespace App\Domain;

use App\Interfaces\FineCalculatorInterface;

class JournalFineCalculator implements FineCalculatorInterface
{
    private const RATE_PER_DAY = 2000;

    public function calculate(int $daysLate): int
    {
        return max(0, $daysLate) * self::RATE_PER_DAY;
    }
}
