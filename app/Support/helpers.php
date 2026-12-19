<?php

use App\Models\Hotel;
use App\Support\Money;

if (! function_exists('cur')) {
    /** Currency symbol of the hotel being viewed (dashboard: the selected hotel). */
    function cur(?string $code = null): string
    {
        return Money::symbol($code ?? Hotel::current()->currency);
    }
}

if (! function_exists('money')) {
    function money($amount, ?string $code = null): string
    {
        return Money::format($amount, $code ?? Hotel::current()->currency);
    }
}
