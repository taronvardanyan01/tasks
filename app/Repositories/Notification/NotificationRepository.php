<?php

namespace App\Repositories\Notification;

use App\Models\Notification;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function insert(array $data): bool
    {
        return Notification::query()->insert($data);
    }
}
