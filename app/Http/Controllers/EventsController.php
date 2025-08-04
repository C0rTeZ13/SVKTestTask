<?php

namespace App\Http\Controllers;

use App\Services\TicketGatewayInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EventsController extends Controller
{
    public function __construct(private readonly TicketGatewayInterface $gateway) {}

    public function eventCurrent(int $id): JsonResponse
    {
        return response()->json($this->gateway->eventCurrent($id));
    }

    public function eventReserve(int $id, Request $request): JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string'],
            'places' => ['required', 'array', 'min:1'],
            'places.*' => ['required', 'integer'],
        ]);

        return response()->json($this->gateway->eventReserve($id, $request->get('name'), $request->get('places')));
    }
}
