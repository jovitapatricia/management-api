<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'news_id',
        'action',
        'description',
    ];

    // Relasi: log milik 1 berita
    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
