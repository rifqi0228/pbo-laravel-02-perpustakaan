<?php

namespace App\Models;

use App\Domain\Book;
use App\Domain\Journal;
use App\Domain\LibraryItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    protected $fillable = ['category_id', 'type', 'title', 'author', 'year', 'stock'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function toDomain(): LibraryItem
    {
        $class = $this->type === 'book' ? Book::class : Journal::class;

        return new $class($this->title, $this->author, $this->stock);
    }
}
