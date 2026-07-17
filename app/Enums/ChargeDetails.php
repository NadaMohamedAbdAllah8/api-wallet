<?php

namespace App\Enums;

enum ChargeDetails: string
{
    case SHARED = 'SHA';
    case DEBTOR = 'OUR';
    case CREDITOR = 'BEN';

    public static function default(): self
    {
        return self::SHARED;
    }
}
