<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    use HasFactory;

    protected $table = 'komentar';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = ['pengunjung', 'isi', 'news_id'];

    // Relasi: satu komentar milik satu berita
    public function news()
    {
        return $this->belongsTo(News::class, 'news_id');
    }
}
