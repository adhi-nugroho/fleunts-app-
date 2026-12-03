<?php

namespace App\Enums;

enum RoleAllow: string
{
    case Student = 'student';
    case Teacher = 'teacher';
    case Admin = 'admin';
    case Moderator = 'moderator';
    case HeadOfAcademic = 'head_of_academic';
    case GeneralAffair = 'ga';
    case IT = 'it';

    public function level(): ?int
    {
        return match ($this) {
            self::Admin => 1,
            self::Teacher => 4,
            self::Student => 5,
            self::HeadOfAcademic => 7,
            self::IT => 8,
            default => null,
        };
    }

    public static function fromLevel(int $level): ?self
    {
        foreach (self::cases() as $role) {
            if ($role->level() === $level) {
                return $role;
            }
        }

        return null;
    }
}
