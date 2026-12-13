<?php

namespace App\Exceptions;

class StockEmptyException extends LoanException
{
    protected $message = 'Stok koleksi sedang habis.';
}
