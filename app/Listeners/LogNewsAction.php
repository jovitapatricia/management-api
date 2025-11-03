<?php

namespace App\Listeners;

use App\Events\NewsActionEvent;
use App\Models\NewsLog;

class LogNewsAction
{
    public function handle(NewsActionEvent $event): void
    {
        NewsLog::create([
            'news_id' => $event->news->id,
            'user_id' => $event->user->id,
            'action'  => $event->action,
        ]);
    }
}
