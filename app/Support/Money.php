<?php

namespace App\Support;

class Money
{
    public static function format(int $cents): string
    {
        return 'LKR '.number_format($cents / 100, $cents % 100 === 0 ? 0 : 2);
    }

    public static function rupees(int $cents): int
    {
        return intdiv($cents, 100);
    }
}
