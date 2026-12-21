<?php

namespace App\Enums;

enum EmployeeTypeEnum: string
{
    case Permanent = 'permanent';
    case Temporary = 'temporary';
    case Reserve   = 'reserve';
    case Foreign   = 'foreign';

    /**
     * Thai label for this type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Permanent => 'พนักงานประจำ',
            self::Temporary => 'พนักงานรายวัน',
            self::Reserve   => 'สแปร์พนักงานทำความสะอาด',
            self::Foreign   => 'พนักงานต่างชาติ',
        };
    }

    /**
     * All cases as [{ id, value, name }] for API responses.
     */
    public static function options(): array
    {
        return array_map(fn(self $case) => [
            'id'    => $case->value,
            'value' => $case->value,
            'name'  => $case->label(),
        ], self::cases());
    }

    /**
     * All raw values (for validation Rule::in).
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
