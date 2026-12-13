<?php
namespace App\Entities;

use App\Contracts\NotifiableInterface;

class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->creator = $creator;
        $this->changeTitle($title);
        $this->changePriority($priority);

        if (!in_array($status, ['ouvert', 'en_cours', 'ferme'], true)) {
            throw new \InvalidArgumentException('État invalide.');
        }
        $this->status = $status;
    }

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getPriority(): string { return $this->priority; }
    public function getStatus(): string { return $this->status; }
    public function getCreator(): User { return $this->creator; }

    public function display(): void
    {
        echo 'ID : ' . $this->id . PHP_EOL;
        echo 'Titre : ' . $this->title . PHP_EOL;
        echo 'Description : ' . $this->description . PHP_EOL;
        echo 'Priorité : ' . $this->priority . PHP_EOL;
        echo 'État : ' . $this->status . PHP_EOL;
        echo 'Créateur : ' . $this->creator->getName() . PHP_EOL;
        if ($this->assignedTechnician !== null) {
            echo 'Technicien : ' . $this->assignedTechnician->getName() . PHP_EOL;
        }
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new \InvalidArgumentException('Le titre ne peut pas être vide.');
        }
        $this->title = trim($newTitle);
    }

    public function changePriority(string $priority): void
    {
        if (!in_array($priority, ['basse', 'normale', 'haute', 'critique'], true)) {
            throw new \InvalidArgumentException('Priorité invalide.');
        }
        $this->priority = $priority;
    }

    public function close(): void { $this->status = 'ferme'; }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void { $this->assignedTechnician = null; }

    public function addComment(Comment $comment): void
    {
        if ($comment->getTicketId() !== $this->id) {
            throw new \InvalidArgumentException('Ce commentaire ne correspond pas à ce ticket.');
        }
        $this->comments[] = $comment;
    }

    public function getComments(): array { return $this->comments; }

    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' - ' . $this->title . ' est ' . $this->status;
    }
}
