<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Repositories\NewsRepository;
use App\Http\Resources\NewsResource;
use Illuminate\Http\Request;
use App\Events\NewsCreated;
use App\Events\NewsUpdated; 
use App\Events\NewsDeleted;
use App\Models\News;
use App\Http\Middleware\CheckAdmin; 

class NewsController extends Controller
{
    protected $newsRepo;

    public function __construct(NewsRepository $newsRepo)
    {
        $this->newsRepo = $newsRepo;

        
        $this->middleware('auth:api');
        $this->middleware(CheckAdmin::class)->only(['store', 'update', 'destroy']);
    }

    public function index()
    {
        $news = $this->newsRepo->paginate(10);
        return NewsResource::collection($news);
    }

    public function show($id)
    {
        $news = $this->newsRepo->find($id);
        if (!$news) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return new NewsResource($news);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => 'required|string',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = $path; // simpan path di DB
        }

        $news = $this->newsRepo->create($data);
        event(new NewsCreated($news));

        return new NewsResource($news);
    }

    public function update(Request $request, $id)
    {
        $news = $this->newsRepo->find($id);
        if (!$news) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $data = $request->validate([
            'title'   => 'sometimes|required|string',
            'content' => 'sometimes|required|string',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus image lama jika ada
            if ($news->image) {
                \Storage::disk('public')->delete($news->image);
            }

            // Simpan image baru di folder 'news'
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = $path; // contoh: 'news/contoh_berita1.jpeg'
        }

        $news = $this->newsRepo->update($news, $data);
        event(new NewsUpdated($news));

        return new NewsResource($news);
    }


    public function destroy($id)
    {
        $news = $this->newsRepo->find($id);
        if (!$news) {
            return response()->json(['message' => 'Not found'], 404);
        }

        event(new NewsDeleted($news));
        $this->newsRepo->delete($news);

        return response()->json(['message' => 'Deleted successfully']);
    }
}
