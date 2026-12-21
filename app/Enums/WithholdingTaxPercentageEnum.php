<?php

namespace App\Enums;

/**
 * อัตราหัก ณ ที่จ่าย สำหรับรายรับ/รายจ่าย
 */
enum WithholdingTaxPercentageEnum: string
{
    case None    = 'none';
    case Tax1    = '1';
    case Tax3    = '3';
    case Tax5    = '5';

    /**
     * Thai label for this withholding tax type.
     */
    public function label(): string
    {
        return match ($this) {
            self::None => 'ไม่มีหัก ณ ที่จ่าย (0%)',
            self::Tax1 => 'หัก ณ ที่จ่าย 1%',
            self::Tax3 => 'หัก ณ ที่จ่าย 3%',
            self::Tax5 => 'หัก ณ ที่จ่าย 5%',
        };
    }

    /**
     * Tax rate as decimal (e.g. 0.03 for 3%).
     */
    public function rate(): float
    {
        return match ($this) {
            self::None => 0.0,
            self::Tax1 => 0.01,
            self::Tax3 => 0.03,
            self::Tax5 => 0.05,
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
