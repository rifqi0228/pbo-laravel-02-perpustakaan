<?php

namespace App\Domain;

class Journal extends LibraryItem
{
    public function getType(): string
    {
        return 'Jurnal';
    }

    public function getLoanDays(): int
    {
        return 3;
    }
}
