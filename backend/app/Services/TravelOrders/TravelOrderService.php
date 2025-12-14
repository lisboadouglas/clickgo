<?php

namespace App\Services\TravelOrders;

use App\Domain\TravelOrders\Exceptions\TravelOrderCannotBeCancelled;
use App\Models\TravelOrder;
use App\Enums\TravelOrderStatus;
use App\Events\TravelOrderStatusUpdated;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class TravelOrderService
{
    public function create(User $user, array $data): TravelOrder
    {
        $order =  $user->travelOrders()->create([
            ...$data,
            'status' => TravelOrderStatus::REQUESTED,
        ]);

        return $order->refresh();
    }

    public function list(User $user, array $filters = []): Collection
    {
        return TravelOrder::query()
            ->where('user_id', $user->id)
            ->when($filters['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->get();
    }

    public function updateStatus(TravelOrder $order, TravelOrderStatus $status): TravelOrder
    {
        $order->update(['status' => $status]);
        event(new TravelOrderStatusUpdated($order));
        return $order->refresh();
    }

    public function cancel(TravelOrder $order): TravelOrder
    {
        if ($order->status === TravelOrderStatus::APPROVED) {
            throw new TravelOrderCannotBeCancelled();
        }
        $order->update(['status' => TravelOrderStatus::CANCELLED]);
        return $order->refresh();
    }
}
