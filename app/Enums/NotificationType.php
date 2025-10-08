<?php

namespace App\Enums;

enum NotificationType: string
{
    case TASK_ASSIGNED = 'task_assigned';
    case STATUS_CHANGED = 'status_changed';
    case OVERDUE = 'overdue';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::TASK_ASSIGNED => 'Task Assigned',
            self::STATUS_CHANGED => 'Status Changed',
            self::OVERDUE => 'Overdue',
        };
    }
}