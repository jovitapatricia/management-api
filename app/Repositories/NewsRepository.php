<?php

namespace App\Repositories;

use App\Models\News;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NewsRepository
{
    protected $model;

    public function __construct(News $news)
    {
        $this->model = $news;
    }

    // Ambil semua news (bisa pake pagination)
    public function all(): Collection
    {
        return $this->model->all();
    }

    // Pagination
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->orderBy('created_at', 'desc')->paginate($perPage);
    }

    // Cari news by ID
    public function find(int $id): ?News
    {
        return $this->model->find($id);
    }

    // Buat news baru
    public function create(array $data): News
    {
        return $this->model->create($data);
    }

    // Update news
    public function update(News $news, array $data): News
    {
        $news->update($data);
        return $news;
    }

    // Delete news
    public function delete(News $news): bool
    {
        return $news->delete();
    }
}
