<?php

namespace App\Repositories;

use App\Models\Comment;

class CommentRepository
{
    public function getByNewsId($newsId, $perPage = 10)
    {
        return Comment::where('news_id', $newsId)->latest()->paginate($perPage);
    }

    public function create(array $data)
    {
        return Comment::create($data);
    }
}
