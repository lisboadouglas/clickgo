<?php

namespace App\Services\Notifications;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class NotificationService
{
    public function list(User $user, array $filters = []): Collection
    {
        return $user->notifications()
            ->when(isset($filters['is_read']), function ($query) use ($filters) {
                $filters['is_read']
                    ? $query->whereNotNull('read_at')
                    : $query->whereNull('read_at');
            })
            ->latest()
            ->get();
    }

    public function markAsRead(User $user, int $notificationId): void
    {
        $notification = $user->notifications()->where('id', $notificationId)->firstOrFail();
        $notification->update(['read_at' => now()]);
    }
}
