<?php
namespace App\Controllers;

use App\Services\TicketService;

class TicketController
{
    public function __construct(private TicketService $service) {}
    public function listForUser(int $userId, string $role): array { return $this->service->getTicketsForUser($userId, $role); }
}
