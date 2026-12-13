
<?php

require_once __DIR__ . '/user.php';

class Client extends \User
{
    public function getRole(): string
    {
        return 'client';
    }
}
