<?php

namespace App\Repositories;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Collection;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function create(array $attributes): Order
    {
        return Order::create($attributes);
    }

    public function all(): Collection
    {
        return Order::latest('id')->get();
    }

    public function find(int $id): ?Order
    {
        return Order::find($id);
    }

    public function totalRevenue(): float
    {
        return (float) Order::where('status', OrderStatus::Paid)->sum('amount');
    }
}
