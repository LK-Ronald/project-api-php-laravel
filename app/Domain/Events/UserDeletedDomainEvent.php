<?php

namespace App\Domain\Events;

use App\Domain\ValueObjects\UserId;

class UserDeletedDomainEvent extends DomainEvent
{
    private $userId;

    public function __construct(UserId $userId)
    {
        parent::__construct('user.deleted');
        $this->userId = $userId;
    }

    public function userId()
    {
        return $this->userId;
    }

    public function payload()
    {
        return [
            'id' => $this->userId->value(),
        ];
    }
}
