<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Notifications\NotificationService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class NotificationController extends Controller
{

    public function __construct(
        public readonly NotificationService $service
    ) {}
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['is_read']);
        $notifications = $this->service->list($request->user(), $filters);
        return response()->json([
            'status' => 'success',
            'data' => $notifications,
        ]);
    }
    public function markAsRead(Request $request, int $notificationId): JsonResponse
    {
        $this->service->markAsRead($request->user(), $notificationId);
        return response()->json(['status' => 'success', 'message' => 'Notification marked as read.']);
    }
}
