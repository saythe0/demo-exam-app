<?php

namespace App\Enums;

enum ApplicationStatusEnum: string
{
    case NEW = 'new';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::NEW => 'Новая',
            self::IN_PROGRESS => 'Мероприятие назначено',
            self::COMPLETED => 'Мероприятие завершено',
        };
    }
}
