<?php

namespace App\Enums;

abstract class CustomerContractStatusEnum
{
    const ACTIVE          = 'active';
    const WAITING_RENEWAL = 'waiting_renewal';
    const EXPIRE          = 'expire';
    const CANCEL          = 'cancel';

    public static function getTypes(): array
    {
        return [
            self::ACTIVE,
            self::WAITING_RENEWAL,
            self::EXPIRE,
            self::CANCEL,
        ];
    }

    public static function getTypeLabel(string $type): string
    {
        return match ($type) {
            self::ACTIVE          => 'อยู่ระหว่างสัญญา',
            self::WAITING_RENEWAL => 'รอต่อสัญญา',
            self::EXPIRE          => 'หมดสัญญา',
            self::CANCEL          => 'ยกเลิกสัญญา',
            default               => 'ไม่ทราบสถานะ',
        };
    }

    public static function getList(): array
    {
        return array_map(fn($s) => [
            'id'    => $s,
            'value' => $s,
            'name'  => self::getTypeLabel($s),
        ], self::getTypes());
    }

    public static function isValidType(string $type): bool
    {
        return in_array($type, self::getTypes());
    }
}
