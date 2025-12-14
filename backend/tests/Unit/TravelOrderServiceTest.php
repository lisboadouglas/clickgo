<?php

use App\Models\User;
use App\Models\TravelOrder;
use App\Enums\TravelOrderStatus;
use App\Services\TravelOrders\TravelOrderService;
use App\Domain\TravelOrders\Exceptions\TravelOrderCannotBeCancelled;

it('cria pedido associado ao usuário', function () {
    $user = User::factory()->create();
    $service = new TravelOrderService();

    $order = $service->create($user, [
        'destination' => 'Rio de Janeiro',
        'departure_date' => now()->addDays(5),
        'return_date' => now()->addDays(10),
    ]);

    expect($order)
        ->toBeInstanceOf(TravelOrder::class)
        ->and($order->user_id)->toBe($user->id)
        ->and($order->status)->toBe(TravelOrderStatus::REQUESTED);
});

it('lista pedidos do usuário corretamente', function () {
    $user = User::factory()->create();
    TravelOrder::factory()->count(2)->create(['user_id' => $user->id]);

    $service = new TravelOrderService();

    $orders = $service->list($user);

    expect($orders)->toHaveCount(2);
});

it('lança exceção ao tentar cancelar pedido aprovado', function () {
    $order = TravelOrder::factory()->create([
        'status' => TravelOrderStatus::APPROVED,
    ]);

    $service = app(TravelOrderService::class);

    $service->cancel($order);
})->throws(TravelOrderCannotBeCancelled::class);
