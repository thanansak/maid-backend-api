<?php

namespace App\Enums;

/**
 * ประเภท VAT (ภาษีมูลค่าเพิ่ม) สำหรับรายรับ/รายจ่าย
 */
enum VatTypeEnum: string
{
    case None    = 'none';
    case Vat7    = 'vat_7';

    /**
     * Thai label for this VAT type.
     */
    public function label(): string
    {
        return match ($this) {
            self::None  => 'ไม่มี VAT (0%)',
            self::Vat7  => 'VAT 7%',
        };
    }

    /**
     * VAT rate as decimal (e.g. 0.07 for 7%).
     */
    public function rate(): float
    {
        return match ($this) {
            self::None => 0.0,
            self::Vat7 => 0.07,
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
