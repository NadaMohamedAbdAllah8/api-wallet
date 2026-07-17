<?php

namespace App\Enums;

enum PaymentType: string
{
    case DEFAULT = '99';
    case SALARY = '01';
    case INVOICE = '02';

    public static function default(): self
    {
        return self::DEFAULT;
    }
}
