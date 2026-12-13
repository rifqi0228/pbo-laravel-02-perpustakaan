<?php

namespace App\Domain;

class Book extends LibraryItem
{
    public function getType(): string
    {
        return 'Buku';
    }

    public function getLoanDays(): int
    {
        return 7;
    }
}
