<?php

namespace App\Policies;

use App\Enums\TravelOrderStatus;
use App\Models\TravelOrder;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TravelOrderPolicy
{

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TravelOrder $order): bool
    {
        return $user->id === $order->user_id || $user->role === 'admin';
    }


    /**
     * Determine whether the user can update the model.
     */
    public function updateStatus(User $user, TravelOrder $order): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can cancel the model.
     */

    public function cancel(User $user, TravelOrder $order): bool
    {
        return $user->id === $order->user_id && $order->status !== TravelOrderStatus::APPROVED;
    }
}
