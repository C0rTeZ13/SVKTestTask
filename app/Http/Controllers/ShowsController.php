<?php

namespace App\Http\Controllers;

use App\Services\TicketGatewayInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class ShowsController extends Controller
{
    public function __construct(private readonly TicketGatewayInterface $gateway) {}

    public function showsList(): JsonResponse
    {
        return response()->json($this->gateway->showsList());
    }

    public function showCurrent(int $id): JsonResponse
    {
        return response()->json($this->gateway->showCurrent($id));
    }
}
