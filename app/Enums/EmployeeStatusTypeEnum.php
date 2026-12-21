<?php

namespace App\Enums;

abstract class EmployeeStatusTypeEnum
{
    
    const ACTIVE = 'active';
    const WATINGRENEWAL = 'waiting_renewal';
    const EXPIRE = 'expire';
    const CANCEL = 'cancel';

    public static function getlist()
{
    $statuses =[
        self::ACTIVE,
        self::WATINGRENEWAL,
        self::EXPIRE,
        self::CANCEL,
    ];
    return collect(array_map(function ($item){
        return[
            'id'=> $item,
            'value'=> $item,
            'name'=>self::getTypeLabel($item),
        ];
    }, $statuses));
}
    public static function getTypeLabel($type)
    {
        switch ($type) {
            case self::ACTIVE:
                return 'อยู่ระหว่างสัญญา';
            case self::WATINGRENEWAL:
                return 'รอต่อสัญญา';
            case self::EXPIRE:
                return 'หมดสัญญา';
            case self::CANCEL:
                return 'ยกเลิกสัญญา';
            default:
                return 'ไม่ทราบสถานะ';
        };
    }

    public static function isVaildType($type)
    {
        return in_array($type, self::getTypes());
    }

    public static function getTypes()
    {
        return [
            self::ACTIVE,
            self::WATINGRENEWAL,
            self::EXPIRE,
            self::CANCEL,
        ];
    }
}
