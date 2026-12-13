<?php
namespace App\Services;

use App\Repositories\TicketRepository;
use InvalidArgumentException;

class TicketService
{
    public function __construct(private TicketRepository $repository) {}

    public function createTicket(string $title, string $description, string $priority, int $userId): int
    {
        $title = trim($title); $description = trim($description);
        if ($title === '') throw new InvalidArgumentException('Le titre est obligatoire.');
        if (mb_strlen($description) < 10) throw new InvalidArgumentException('La description doit contenir au moins 10 caractères.');
        if (!in_array($priority, ['low','normal','high','urgent'], true)) throw new InvalidArgumentException('Priorité invalide.');
        if ($userId <= 0) throw new InvalidArgumentException('Utilisateur invalide.');
        return $this->repository->create(['title'=>$title,'description'=>$description,'priority'=>$priority,'status'=>'open','user_id'=>$userId]);
    }
    public function getTicketsForUser(int $userId, string $role): array
    {
        return $role === 'technician' || $role === 'admin' ? $this->repository->findAll() : $this->repository->findByUserId($userId);
    }
    public function updateTicket(int $id, string $title, string $description, string $priority, string $status, int $userId, string $role): bool
    {
        $ticket = $this->repository->findById($id);
        if (!$ticket) throw new InvalidArgumentException('Ticket introuvable.');
        if ($role === 'user' && (int)$ticket['user_id'] !== $userId) throw new InvalidArgumentException('Accès interdit à ce ticket.');
        if (trim($title)==='' || mb_strlen(trim($description))<10) throw new InvalidArgumentException('Titre ou description invalide.');
        if (!in_array($priority,['low','normal','high','urgent'],true)) throw new InvalidArgumentException('Priorité invalide.');
        if (!in_array($status,['open','in_progress','waiting','closed'],true)) throw new InvalidArgumentException('Statut invalide.');
        return $this->repository->update(['id'=>$id,'title'=>trim($title),'description'=>trim($description),'priority'=>$priority,'status'=>$status]);
    }
    public function deleteTicket(int $id, int $userId, string $role): bool
    {
        $ticket=$this->repository->findById($id);
        if (!$ticket) return false;
        if ($role !== 'admin' && (int)$ticket['user_id'] !== $userId) throw new InvalidArgumentException('Suppression non autorisée.');
        return $this->repository->delete($id);
    }
}
