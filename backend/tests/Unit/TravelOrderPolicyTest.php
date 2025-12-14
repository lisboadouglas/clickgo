<?php

use App\Models\User;
use App\Models\TravelOrder;
use App\Enums\TravelOrderStatus;
use Illuminate\Support\Facades\Gate;

it('permite admin atualizar status', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $order = TravelOrder::factory()->create([
        'status' => TravelOrderStatus::REQUESTED,
    ]);

    $can = Gate::forUser($admin)->allows('updateStatus', $order);

    expect($can)->toBeTrue();
});

it('bloqueia usuário comum de atualizar status', function () {
    $user = User::factory()->create(['role' => 'user']);
    $order = TravelOrder::factory()->create([
        'user_id' => $user->id,
        'status' => TravelOrderStatus::APPROVED,
    ]);

    $can = Gate::forUser($user)->allows('updateStatus', $order);

    expect($can)->toBeFalse();
});

it('impede cancelamento de pedido aprovado', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $order = TravelOrder::factory()->create([
        'status' => TravelOrderStatus::APPROVED,
    ]);

    $can = Gate::forUser($admin)->allows('cancel', $order);

    expect($can)->toBeFalse();
});
