<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        'App\Events\NewsCreated' => [
            'App\Listeners\LogNewsActivity',
        ],
        'App\Events\NewsUpdated' => [
            'App\Listeners\LogNewsActivity',
        ],
        'App\Events\NewsDeleted' => [
            'App\Listeners\LogNewsActivity',
        ],
    ];

    public function boot(): void
    {
        //
    }
}
