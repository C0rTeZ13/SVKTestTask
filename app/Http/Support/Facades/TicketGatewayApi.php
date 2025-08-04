<?php

namespace App\Http\Support\Facades;

use App\Services\TicketGatewayInterface;
use Exception;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\HttpException;

class TicketGatewayApi implements TicketGatewayInterface
{
    protected ?string $baseUrl;
    protected ?string $token;

    public function __construct()
    {
        $this->baseUrl = config('services.test_task.url');
        $this->token = config('services.test_task.token');

        if (!$this->baseUrl || !$this->token) {
            throw new Exception('Неверный адрес или отсутствуют API токен в настройках окружения.');
        }
    }

    protected function request(): PendingRequest
    {
        return Http::withToken($this->token)
            ->baseUrl($this->baseUrl)
            ->acceptJson();
    }

    public function showsList(): array
    {
        return $this->request()->get('/shows')->json();
    }

    public function showCurrent(int $showId): array
    {
        return $this->request()->get("/shows/{$showId}/events")->json();
    }

    public function eventCurrent(int $eventId): array
    {
        return $this->request()->get("/events/{$eventId}/places")->json();
    }

    public function eventReserve(int $eventId, string $name, array $places): array
    {
        $response = $this->request()->post("/events/{$eventId}/reserve", [
            'name' => $name,
            'places' => $places,
        ])->json();

        if (empty($response['response'])) {
            throw new HttpException(400, $response['error'] ?? 'Ошибка при бронировании');
        }

        return $response;
    }
}
