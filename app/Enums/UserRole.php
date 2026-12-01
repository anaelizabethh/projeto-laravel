<?php

namespace App\Enums;

enum UserRole: string
{
    case Administrator = 'administrator';
    case Teacher = 'teacher';
    case Student = 'student';

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Administrator => 'admin.dashboard',
            self::Teacher => 'teacher.dashboard',
            self::Student => 'student.dashboard',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Administrator => 'Administrador',
            self::Teacher => 'Professor',
            self::Student => 'Aluno',
        };
    }
}
