<?php
namespace App\Entities;

use App\Contracts\NotifiableInterface;

class Comment implements NotifiableInterface
{
    private int $id;
    private int $ticketId;
    private string $content;
    private User $author;

    public function __construct(int $id, int $ticketId, string $content, User $author)
    {
        if (trim($content) === '') {
            throw new \InvalidArgumentException('Le commentaire ne peut pas être vide.');
        }
        $this->id = $id;
        $this->ticketId = $ticketId;
        $this->content = trim($content);
        $this->author = $author;
    }

    public function getContent(): string { return $this->content; }
    public function getAuthor(): User { return $this->author; }
    public function getTicketId(): int { return $this->ticketId; }

    public function display(): void
    {
        echo $this->author->getName() . ' : ' . $this->content . PHP_EOL;
    }

    public function getNotificationMessage(): string
    {
        return 'Nouveau commentaire sur le ticket #' . $this->ticketId;
    }
}
