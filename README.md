# Tasarım Desenleri (Design Patterns) - Laravel Uygulaması

Bu proje, "Tasarım Desenleri ve Laravel Uygulamaları" ödevinin uygulama kısmıdır.
Basit bir **sipariş sistemi** üzerinde dört tasarım deseni birlikte çalışır:

| Desen | Nerede | Çözdüğü problem |
|-------|--------|-----------------|
| **Strategy** | `app/Payments/*` | Birden fazla ödeme yönteminin if/else olmadan yönetilmesi |
| **Factory** | `app/Notifiers/NotifierFactory.php` | Bildirim kanalı nesnelerinin tek yerde üretilmesi |
| **Observer** | `app/Observers/OrderObserver.php` | Sipariş oluşunca bildirimin sipariş koduna dokunmadan gönderilmesi |
| **Repository** | `app/Repositories/*` | Veritabanı erişiminin iş mantığından ayrılması |

Ayrıca **Dependency Injection** kullanılır (`AppServiceProvider` içinde arayüz-sınıf bağlaması,
`OrderService` ve `OrderController` constructor enjeksiyonu).

Karşılaştırmalı analiz için desensiz çözüm `app/Comparison/NaivePaymentService.php`
dosyasındadır; `tests/Unit/ComparisonTest.php` iki çözümün aynı sonucu verdiğini gösterir.

## Gereksinimler

- PHP 8.3 veya üzeri (`pdo_sqlite`, `mbstring`, `xml`, `curl` eklentileri)
- Composer 2

## Kurulum ve çalıştırma

```bash
mkdir -p bootstrap/cache storage/logs storage/app storage/framework/cache/data storage/framework/sessions storage/framework/views
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # .env içinde DB_CONNECTION=sqlite varsayılandır
php artisan migrate
php artisan serve
```

Tarayıcıdan http://127.0.0.1:8000/orders adresini açın. Formdan sipariş oluşturun.

E-posta, SMS ve push bildirimleri gerçek servis kullanmaz; `MAIL_MAILER=log` olduğu için
çıktılar `storage/logs/laravel.log` dosyasına yazılır.

## Testler

```bash
php artisan test
# veya ayrıntılı çıktı için:
vendor/bin/phpunit --testdox
```

12 test, 35 doğrulama içerir (Strategy, Factory, Observer, Repository, HTTP akışı, karşılaştırma).

## Klasör yapısı (ödeve özgü dosyalar)

```
app/
  Enums/          PaymentMethod, NotificationChannel, OrderStatus
  Payments/       PaymentStrategy (arayüz), CreditCard/Papara/BankTransfer, PaymentProcessor (context)
  Notifiers/      Notifier (arayüz), Email/Sms/Push, NotifierFactory
  Observers/      OrderObserver
  Repositories/   OrderRepositoryInterface, EloquentOrderRepository
  Services/       OrderService
  Comparison/     NaivePaymentService (desensiz çözüm)
  Mail/           OrderCreatedMail
  Http/Controllers/OrderController.php
tests/            Unit ve Feature testleri
```

## Güvenlik notu

Depoda parola, API anahtarı veya kişisel bilgi yoktur. `.env` dosyası paylaşılmaz;
`.env.example` kullanılır. Ödeme ve bildirim servisleri simülasyondur.
