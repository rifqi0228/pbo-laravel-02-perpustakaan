<?php

namespace App\Exceptions;

class AlreadyReturnedException extends LoanException
{
    protected $message = 'Pinjaman ini sudah dikembalikan.';
}
