<?php

namespace App\Listeners;

use App\Events\UserLeveledUp;

class NotifyUserLevelUp
{
    public function handle(UserLeveledUp $event)
    {
        // Кладем сообщение в сессию (Flash). Оно будет доступно только при следующем рендере страницы.
        session()->flash('level_up', "Поздравляем! Ваш уровень теперь {$event->newLevel}! 🎉");
    }
}
