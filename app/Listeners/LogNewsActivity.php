<?php

namespace App\Listeners;

use App\Models\News;
use Illuminate\Support\Facades\DB;

class LogNewsActivity
{
    public function handle($event)
    {
        $action = 'unknown';

        switch (get_class($event)) {
            case 'App\Events\NewsCreated':
                $action = 'created';
                break;
            case 'App\Events\NewsUpdated':
                $action = 'updated';
                break;
            case 'App\Events\NewsDeleted':
                $action = 'deleted';
                break;
        }

        DB::table('news_logs')->insert([
            'news_id'   => $event->news->id,
            'user_id'   => $event->news->user_id,
            'action'    => $action,
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);
    }
}
