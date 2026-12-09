<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Support\Collection;

/** REPOSITORY PATTERN - İş mantığı yalnızca bu arayüzü bilir. */
interface OrderRepositoryInterface
{
    public function create(array $attributes): Order;

    public function all(): Collection;

    public function find(int $id): ?Order;

    public function totalRevenue(): float;
}
