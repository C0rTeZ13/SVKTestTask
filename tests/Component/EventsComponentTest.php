<?php

namespace Tests\Component;

use App\Services\TicketGatewayInterface;
use Mockery;
use Tests\ComponentTestCase;

uses(ComponentTestCase::class);

test('POST /events/{id}/reserve 200', function () {
    $mock = Mockery::mock(TicketGatewayInterface::class);

    $eventId = 1;
    $payload = [
        'name' => 'Иван',
        'places' => [1, 2, 3],
    ];

    $expectedResponse = [
        'success' => true,
        'reservation_id' => 'abc123',
    ];

    $mock->shouldReceive('eventReserve')
        ->once()
        ->with($eventId, $payload['name'], $payload['places'])
        ->andReturn($expectedResponse);

    app()->instance(TicketGatewayInterface::class, $mock);

    $this->postJson("/api/events/{$eventId}/reserve", $payload)
        ->assertOk()
        ->assertJson($expectedResponse);
});