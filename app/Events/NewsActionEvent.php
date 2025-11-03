<?php

namespace App\Events;

use App\Models\News;
use App\Models\User;
use Illuminate\Queue\SerializesModels;

class NewsActionEvent
{
    use SerializesModels;

    public $news;
    public $user;
    public $action;

    public function __construct(News $news, User $user, string $action)
    {
        $this->news = $news;
        $this->user = $user;
        $this->action = $action;
    }
}
