<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'super-admin';
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case ACCOUNTANT = 'accountant';
    case STAFF = 'staff';

    public function label(): string
    {
        return match($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::ADMIN => 'Admin',
            self::MANAGER => 'Manager',
            self::ACCOUNTANT => 'Accountant',
            self::STAFF => 'Staff',
        };
    }
    public function color(): string
    {
        return match($this) {
            self::SUPER_ADMIN => 'green',
            self::ADMIN => 'blue',
            self::MANAGER => 'purple',
            self::ACCOUNTANT => 'yellow',
            self::STAFF => 'orange',
        };
    }
    
    public static function options(): array
    {
        return array_map(fn($case) => [
            'label' => $case->label(),
            'value' => $case->value,
        ], self::cases());
    }
}
