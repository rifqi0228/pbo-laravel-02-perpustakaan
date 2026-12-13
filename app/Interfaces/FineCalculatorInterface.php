<?php

namespace App\Interfaces;

interface FineCalculatorInterface
{
    public function calculate(int $daysLate): int;
}
