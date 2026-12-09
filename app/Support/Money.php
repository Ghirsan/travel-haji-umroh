<?php

namespace App\Support;

class Money
{
    /**
     * Format an integer amount in Indonesian Rupiah.
     */
    public static function rupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
