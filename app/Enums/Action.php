<?php

namespace App\Enums;

enum Action: string
{
    case SUBMIT = 'SUBMIT';
    case UPDATE = 'UPDATE';
    case RECOVERY = 'RECOVERY';
    case DELETE = 'DELETE';
    case PAID = 'PAID';
    case APPROVED = 'APPROVED';
    case REJECTED = 'REJECTED';
}
