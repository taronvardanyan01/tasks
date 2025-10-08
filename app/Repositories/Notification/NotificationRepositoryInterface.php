<?php

namespace App\Repositories\Notification;

interface NotificationRepositoryInterface
{
    public function insert(array $data): bool;
}
