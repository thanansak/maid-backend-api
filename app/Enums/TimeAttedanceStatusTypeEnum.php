<?php

namespace App\Enums;

abstract class TimeAttedanceStatusTypeEnum
{
    
    const PRESENT = 'present';
    const ABSENT = 'absent';
    const LEAVE = 'leave';
    public static function getlist()
{
    $statuses =[
        self::PRESENT,
        self::ABSENT,
        self::LEAVE,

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
            case self::PRESENT:
                return 'มา';
            case self::ABSENT:
                return 'ไม่มา';
            case self::LEAVE:
                return 'ลา';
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
            self::PRESENT,
            self::ABSENT,
            self::LEAVE,
        ];
    }
}