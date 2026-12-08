
<?php

class ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->description = $description;

        $this->changeTitle($title);
        $this->changePriority($priority);

        $allowedStatuses = ['ouvert', 'en_cours', 'ferme'];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException("État invalide.");
        }

        $this->status = $status;
    }

    // Récupérer l'identifiant
    public function getId(): int
    {
        return $this->id;
    }

    // Récupérer le titre
    public function getTitle(): string
    {
        return $this->title;
    }

    // Récupérer la priorité
    public function getPriority(): string
    {
        return $this->priority;
    }

    // Récupérer l'état
    public function getStatus(): string
    {
        return $this->status;
    }

    // Afficher les informations du ticket
    public function display(): void
    {
        echo "ID : " . $this->id;
        echo "Titre : " . $this->title;
        echo "Description : " . $this->description;
        echo "Priorité : " . $this->priority ;
        echo "État : " . $this->status ;
        echo "------------------------" ;
    }

    // Modifier le titre
    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }

        $this->title = trim($newTitle);
    }

    // Modifier la priorité
    public function changePriority(string $priority): void
    {
        $allowedPriorities = [
            'basse',
            'normale',
            'haute',
            'critique'
        ];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException("Priorité invalide.");
        }

        $this->priority = $priority;
    }

    // Fermer le ticket
    public function close(): void
    {
        $this->status = 'ferme';
    }
}
