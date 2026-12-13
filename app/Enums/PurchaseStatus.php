<?php

namespace App\Enums;

enum PurchaseStatus: string
{
    case PENDING = 'Pending';
    case RECEIVED = 'Received';
    case CANCELLED = 'Cancelled';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending',
            self::RECEIVED => 'Received',
            self::CANCELLED => 'Cancelled',
        };
    }
}
