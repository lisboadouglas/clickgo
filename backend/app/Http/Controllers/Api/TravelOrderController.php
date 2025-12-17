<?php

namespace App\Http\Controllers\Api;

use App\Enums\TravelOrderStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\TravelOrderCreate;
use App\Http\Resources\TravelOrderResource;
use App\Models\TravelOrder;
use App\Services\TravelOrders\TravelOrderService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Js;
use Symfony\Component\HttpFoundation\Response;

class TravelOrderController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        private readonly TravelOrderService $service
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $orders = $this->service->list(auth()->user(), $request->only('status'));
        return TravelOrderResource::collection($orders);
    }

    public function show(TravelOrder $order): TravelOrderResource
    {
        $order = $this->service->getById(auth()->user(), $order->id);
        return TravelOrderResource::make($order);
    }

    public function store(TravelOrderCreate $request): Response
    {
        $order = $this->service->create(auth()->user(), $request->validated());
        return (new TravelOrderResource($order))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function updateStatus(Request $request, TravelOrder $order): TravelOrderResource
    {
        $this->authorize('updateStatus', $order);
        $status = TravelOrderStatus::from($request->validate(['status' => 'required|string'])['status']);

        $updatedOrder = $this->service->updateStatus($order, $status);
        return TravelOrderResource::make($updatedOrder);
    }

    public function cancel(TravelOrder $order): TravelOrderResource
    {
        $this->authorize('cancel', $order);
        $cancelledOrder = $this->service->cancel($order);
        return TravelOrderResource::make($cancelledOrder);
    }
}
