<?php

namespace App\Domain;

abstract class LibraryItem
{
    public function __construct(
        private string $title,
        private string $author,
        protected int $stock
    ) {
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    abstract public function getType(): string;

    abstract public function getLoanDays(): int;
}
