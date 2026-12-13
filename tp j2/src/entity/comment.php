
<?php

require_once __DIR__ . '/user.php';
require_once __DIR__ . '/contract/notifiableInterface.php';

class Comment implements \NotifiableInterface
{
    private int $id;
    private int $ticketId;
    private string $content;
    private \User $author;

    public function __construct(
        int $id,
        int $ticketId,
        string $content,
        \User $author
    ) {
        $this->id = $id;
        $this->ticketId = $ticketId;
        $this->content = $content;
        $this->author = $author;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getAuthor(): \User
    {
        return $this->author;
    }

    public function display(): void
    {
        echo $this->author->getName() . " : ";
        echo $this->content . PHP_EOL;
    }

    public function getNotificationMessage(): string
{
    return "Un nouveau commentaire a été ajouté au ticket #"
        . $this->ticketId;
}
}
