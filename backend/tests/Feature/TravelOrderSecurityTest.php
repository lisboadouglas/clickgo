<?php

use App\Enums\TravelOrderStatus;
use App\Models\TravelOrder;
use App\Models\User;

it('impede usuário de alterar pedido que não é seu', function () {
    $owner = User::factory()->create();
    $attacker = User::factory()->create();

    $order = TravelOrder::factory()->create([
        'user_id' => $owner->id,
        'status' => TravelOrderStatus::REQUESTED,
    ]);

    $token = auth('api')->login($attacker);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->patchJson("/api/travels/{$order->id}/status", [
            'status' => TravelOrderStatus::APPROVED->value,
        ])
        ->assertStatus(403);
});
