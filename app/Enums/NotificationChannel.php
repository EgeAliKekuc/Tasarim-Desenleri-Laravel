<?php

namespace App\Enums;

enum NotificationChannel: string
{
    case Email = 'email';
    case Sms = 'sms';
    case Push = 'push';

    public function label(): string
    {
        return match ($this) {
            self::Email => 'E-posta',
            self::Sms => 'SMS',
            self::Push => 'Push Bildirim',
        };
    }
}
