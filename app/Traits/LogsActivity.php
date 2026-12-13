<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait LogsActivity
{
    protected function logActivity(string $message): void
    {
        Log::info('[' . class_basename($this) . '] ' . $message);
    }
}
