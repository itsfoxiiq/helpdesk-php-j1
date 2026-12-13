<?php
namespace App\Entities;
use App\Contracts\NotifiableInterface;
class Technician extends User implements NotifiableInterface
{
    private string $speciality;

    public function __construct(
        int $id,
        string $name,
        string $email,
        string $speciality
    ) {
        parent::__construct($id, $name, $email);

        $this->speciality = $speciality;
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return 'technician';
    }

    public function getNotificationMessage(): string
    {
        return "Le technicien " . $this->getName() . " (" . $this->getEmail() . ")"
            . " est spécialisé dans " . $this->speciality;
    }
}
