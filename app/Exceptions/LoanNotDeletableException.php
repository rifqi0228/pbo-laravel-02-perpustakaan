<?php

namespace App\Exceptions;

class LoanNotDeletableException extends LoanException
{
    protected $message = 'Hanya pinjaman yang sudah dikembalikan dan dendanya lunas yang bisa dihapus.';
}
