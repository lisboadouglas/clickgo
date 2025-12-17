<?php

use App\Models\User;
use App\Models\TravelOrder;
use App\Enums\TravelOrderStatus;
use App\Services\TravelOrders\TravelOrderService;

it('permite que o usuário autenticado crie um pedido de viagem', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);

    $response = $this
        ->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/travels', [
            'destination' => 'São Paulo',
            'departure_date' => '2025-01-10',
            'return_date' => '2025-01-20',
        ]);

    $response
        ->assertStatus(201)
        ->assertJsonPath('data.destination', 'São Paulo')
        ->assertJsonPath('data.status', TravelOrderStatus::REQUESTED->value);
});

it('lista apenas os pedidos do usuário autenticado', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    TravelOrder::factory()->create(['user_id' => $user->id]);
    TravelOrder::factory()->create(['user_id' => $otherUser->id]);

    $token = auth('api')->login($user);

    $response = $this
        ->withHeader('Authorization', "Bearer {$token}")
        ->getJson('/api/travels');

    $response
        ->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

it('bloqueia usuário comum ao tentar atualizar status', function () {
    $user = User::factory()->create(['role' => 'user']);
    $order = TravelOrder::factory()->create(['user_id' => $user->id]);

    $token = auth('api')->login($user);

    $this
        ->withHeader('Authorization', "Bearer {$token}")
        ->patchJson("/api/travels/{$order->id}/status", [
            'status' => TravelOrderStatus::APPROVED->value,
        ])
        ->assertStatus(403);
});

it('permite admin aprovar pedido de viagem', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $order = TravelOrder::factory()->create();

    $token = auth('api')->login($admin);

    $this
        ->withHeader('Authorization', "Bearer {$token}")
        ->patchJson("/api/travels/{$order->id}/status", [
            'status' => TravelOrderStatus::APPROVED->value,
        ])
        ->assertStatus(200)
        ->assertJsonPath('data.status', TravelOrderStatus::APPROVED->value);
});
it('cria notificação ao alterar status', function () {
    $user = User::factory()->create();
    $order = TravelOrder::factory()->create([
        'user_id' => $user->id,
    ]);

    app(TravelOrderService::class)
        ->updateStatus($order, TravelOrderStatus::APPROVED);

    expect($user->notifications()->count())->toBe(1);
});
