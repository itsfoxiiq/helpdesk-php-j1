
<?php 

require_once __DIR__ . '/user.php';
require_once __DIR__ . '/technicien.php';
require_once __DIR__ . '/comment.php';

class Ticket implements \NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    private \User $creator;
    private ?\Technician $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        \User $creator
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->creator = $creator;

        $this->changeTitle($title);
        $this->changePriority($priority);

        $allowedStatuses = ['ouvert', 'en_cours', 'ferme'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new \InvalidArgumentException("État invalide.");
        }

        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getCreator(): \User
    {
        return $this->creator;
    }

    public function getAssignedTechnician(): ?\Technician
    {
        return $this->assignedTechnician;
    }

    public function getComments(): array
    {
        return $this->comments;
    }

    public function assignTo(\Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(\Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new \InvalidArgumentException("Titre invalide.");
        }

        $this->title = trim($newTitle);
    }

    public function changePriority(string $priority): void
    {
        $allowedPriorities = [
            'basse',
            'normale',
            'haute',
            'critique'
        ];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new \InvalidArgumentException("Priorité invalide.");
        }

        $this->priority = $priority;
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }

    public function display(): void
    {
        echo "ID : " . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "État : " . $this->status . PHP_EOL;

        echo "Créateur : " . $this->creator->getName() . PHP_EOL;

        if ($this->assignedTechnician !== null) {
            echo "Technicien : "
                . $this->assignedTechnician->getName()
                . PHP_EOL;
        } else {
            echo "Technicien : Aucun" . PHP_EOL;
        }

        echo "Commentaires :" . PHP_EOL;

        foreach ($this->comments as $comment) {
            $comment->display();
        }
    }
    
    public function getNotificationMessage(): string
{
    return "Le ticket #" . $this->id
        . " " . $this->title
        . " est actuellement " . $this->status;
}

}
