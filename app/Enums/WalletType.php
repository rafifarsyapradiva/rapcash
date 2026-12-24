<?php

namespace App\Enums;

enum WalletType: string
{
    case Cash = 'cash';
    case Bank = 'bank';
    case Ewallet = 'ewallet';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Tunai',
            self::Bank => 'Rekening Bank',
            self::Ewallet => 'E-Wallet',
            self::Other => 'Lainnya',
        };
    }
}
