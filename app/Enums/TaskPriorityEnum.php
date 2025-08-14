<?php
declare(strict_types=1);

namespace App\Enums;

enum TaskPriorityEnum: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public function label(): string
    {
        return __('tasks.priority.' . $this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::LOW => 'success',
            self::MEDIUM => 'warning',
            self::HIGH => 'danger',
        };
    }

    public function isLow(): bool
    {
        return $this === self::LOW;
    }

    public function isMedium(): bool
    {
        return $this === self::MEDIUM;
    }

    public function isHigh(): bool
    {
        return $this === self::HIGH;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        $out = [];
        foreach (self::cases() as $case) {
            $out[$case->value] = $case->label();
        }
        return $out;
    }
}
