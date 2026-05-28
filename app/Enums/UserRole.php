<?php

namespace App\Enums;

enum UserRole : int
{
    case STAFF = 1;
    case FINANCE = 2;
    case ADMIN = 3;

    // Optional: Method untuk mendapatkan label (Nama tampilan)
    public function label(): string
    {
        return match($this) {
            self::STAFF => 'Staff',
            self::FINANCE => 'Finance',
            self::ADMIN => 'Administrator',
        };
    }
    }
