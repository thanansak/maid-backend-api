<?php

namespace App\Enums;

abstract class TimeAttedanceTypeEnum
{
    
    const PERMANENT = 'permanent';
    const REPLACEMENT = 'replacement';

    public static function getlist()
{
    $statuses =[
        self::PERMANENT,
        self::REPLACEMENT,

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
            case self::PERMANENT:
                return 'พนักงานประจำ';
            case self::REPLACEMENT:
                return 'พนักงานทดแทน';
            default:
                return 'ไม่ทราบประเภทพนักงาน';
        };
    }

    public static function isVaildType($type)
    {
        return in_array($type, self::getTypes());
    }

    public static function getTypes()
    {
        return [
            self::PERMANENT,
            self::REPLACEMENT,
        ];
    }
}
