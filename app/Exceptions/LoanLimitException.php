<?php

namespace App\Exceptions;

class LoanLimitException extends LoanException
{
    protected $message = 'Anggota sudah mencapai batas 3 pinjaman.';
}
