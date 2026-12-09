<?php

namespace App\Notifiers;

use App\Enums\NotificationChannel;

/**
 * FACTORY PATTERN - Nesne üretimini tek yerde toplar.
 * İstemci, "new EmailNotifier()" gibi somut sınıfları bilmek zorunda kalmaz.
 */
class NotifierFactory
{
    public function make(NotificationChannel $channel): Notifier
    {
        return match ($channel) {
            NotificationChannel::Email => app(EmailNotifier::class),
            NotificationChannel::Sms => app(SmsNotifier::class),
            NotificationChannel::Push => app(PushNotifier::class),
        };
    }
}
