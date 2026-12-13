<?php

namespace App\Enums;

enum Sensitivity: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public function label(): string
    {
        return match($this) {
            self::LOW => 'Low',
            self::MEDIUM => 'Medium',
            self::HIGH => 'High',
        };
    }

    public function dot(): string
    {
        return match($this) {
            self::LOW => 'bg-primary',
            self::MEDIUM => 'bg-warning',
            self::HIGH => 'bg-danger',
        };
    }

    public function badge(): string
    {
        return match($this) {
            self::LOW => 'bg-primary',
            self::MEDIUM => 'bg-warning text-dark',
            self::HIGH => 'bg-danger',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->label()])
            ->toArray();
    }

    public static function config(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [
                $case->value => [
                    'label' => $case->label(),
                    'dot' => $case->dot(),
                    'badge' => $case->badge(),
                ]
            ])
            ->toArray();
    }

    public function badgeHtml(): string
    {
        return sprintf(
            '<span class="badge %s">%s</span>',
            $this->badge(),
            $this->label()
        );
    }
}
