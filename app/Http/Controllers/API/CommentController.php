<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Repositories\CommentRepository;
use App\Http\Resources\CommentResource;
use App\Jobs\ProcessCommentJob; // Pastikan job ini sudah dibuat
use Illuminate\Http\Request;

class CommentController extends Controller
{
    protected $commentRepo;

    public function __construct(CommentRepository $commentRepo)
    {
        $this->commentRepo = $commentRepo;
    }

   
    public function index($id)
    {
        $comments = $this->commentRepo->getByNewsId($id);
        return CommentResource::collection($comments);
    }

    public function store(Request $request, $id)
{
    $request->validate([
        'content' => 'required|string|max:1000',
    ]);

    $userId = auth()->id();
    $content = $request->content;

    ProcessCommentJob::dispatch($id, $userId, $content);

    return response()->json([
        'message' => 'Comment is being processed and will appear soon.'
    ], 202);
}

}
