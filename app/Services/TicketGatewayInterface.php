<?php

namespace App\Services;

interface TicketGatewayInterface
{
    public function showsList(): array;
    public function showCurrent(int $showId): array;
    public function eventCurrent(int $eventId): array;
    public function eventReserve(int $eventId, string $name, array $places): array;
}
