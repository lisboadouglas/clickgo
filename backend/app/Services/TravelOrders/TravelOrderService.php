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
        $query = TravelOrder::query();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('departure_date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('return_date', '<=', $filters['date_to']);
        }

        return $query->get();
    }

    public function getById(User $user, int $orderId): TravelOrder
    {
        $query = TravelOrder::query();
        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        return $query->with('user')->where('id', $orderId)->firstOrFail();
    }

    public function updateStatus(TravelOrder $order, TravelOrderStatus $status): TravelOrder
    {
        $order->update(['status' => $status]);
        event(new TravelOrderStatusUpdated($order));
        $this->notifyStatusChange($order);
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

    private function notifyStatusChange(TravelOrder $order): void
    {
        $order->user->notifications()->create([
            'type' => 'travel_order',
            'title' => 'Status do pedido atualizado',
            'message' => match ($order->status) {
                TravelOrderStatus::APPROVED => 'Seu pedido de viagem foi aprovado.',
                TravelOrderStatus::REJECTED => 'Seu pedido de viagem foi rejeitado.',
                TravelOrderStatus::CANCELLED => 'Seu pedido de viagem foi cancelado.',
                default => 'Status atualizado.',
            },
        ]);
    }
}
