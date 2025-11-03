<?php

namespace App\Jobs;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessCommentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $newsId;
    public $userId;
    public $content;

   
    public function __construct($newsId, $userId, $content)
    {
        $this->newsId = $newsId;
        $this->userId = $userId;
        $this->content = $content;
    }

  
    public function handle(): void
    {
        Comment::create([
            'news_id' => $this->newsId,
            'user_id' => $this->userId,
            'content' => $this->content,
        ]);
    }
}
