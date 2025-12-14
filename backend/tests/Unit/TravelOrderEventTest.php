<?php

use App\Enums\TravelOrderStatus;
use App\Events\TravelOrderStatusUpdated;
use App\Models\TravelOrder;
use App\Models\User;
use Illuminate\Support\Facades\Event;

it('dispara evento ao atualizar status do pedido', function () {
    Event::fake();

    $user = User::factory()->create();
    $order = TravelOrder::factory()->create([
        'user_id' => $user->id,
        'status' => TravelOrderStatus::REQUESTED,
    ]);

    $order->update(['status' => TravelOrderStatus::APPROVED]);

    event(new TravelOrderStatusUpdated($order));

    Event::assertDispatched(TravelOrderStatusUpdated::class);
});
