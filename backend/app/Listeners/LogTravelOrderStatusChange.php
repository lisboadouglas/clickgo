<?php

namespace App\Listeners;

use App\Events\TravelOrderStatusUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class LogTravelOrderStatusChange
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TravelOrderStatusUpdated $event): void
    {
        Log::info('Travel order status changed', [
            'order_id' => $event->order->id,
            'new_status' => $event->order->status->value,
        ]);
    }
}
