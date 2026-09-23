<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class RoleEnum extends Enum
{
    const ADMINISTRATOR = 'ADMINISTRATOR';
    const MAHASISWA = 'MAHASISWA';
    const CUSTOMER = 'CUSTOMER';

    public static function roles(){
        $roles = [
            self::ADMINISTRATOR,
            self::MAHASISWA,
            self::CUSTOMER,
        ];
        return $roles;
    }
}

