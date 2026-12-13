<?php
namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;

class TicketService
{
    private TicketRepositoryInterface $repository;

    public function __construct(TicketRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createTicket(string $title, string $description, User $user): Ticket
    {
        if (trim($title) === '') {
            throw new \InvalidArgumentException('Le titre est obligatoire.');
        }
        if (trim($description) === '') {
            throw new \InvalidArgumentException('La description est obligatoire.');
        }

        $id = 1;
        foreach ($this->repository->findAll() as $oldTicket) {
            if ($oldTicket->getId() >= $id) {
                $id = $oldTicket->getId() + 1;
            }
        }

        $ticket = new Ticket($id, $title, $description, 'normale', 'ouvert', $user);
        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);
        if ($ticket === null) {
            throw new \RuntimeException('Ticket introuvable.');
        }
        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);
        if ($ticket->getStatus() === 'ferme') {
            throw new \RuntimeException('Ce ticket est déjà fermé.');
        }
        $ticket->close();
        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): bool
    {
        if (!$this->repository->delete($id)) {
            throw new \RuntimeException('Ticket introuvable : suppression impossible.');
        }
        return true;
    }
}
