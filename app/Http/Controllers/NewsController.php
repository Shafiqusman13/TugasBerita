<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Komentar;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    // untuk halaman utama / daftar berita
    public function index()
    {
        $semua_berita = News::with('wartawan', 'komentar')
            ->latest()
            ->get();

        return view('news.index', [
            'news_list' => $semua_berita
        ]);
    }

    // untuk halaman detail berita
    public function show(News $news)
    {
        $news->load('wartawan', 'komentar');

        return view('news.show', [
            'news' => $news
        ]);
    }

    // 🔹 method baru untuk menambahkan komentar
    public function addComment(Request $request, News $news)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'isi' => 'required|string',
    ]);

    $data = $request->all();

    // Debug sementara, boleh dihapus setelah berhasil
    // dd($data);

    $news->komentar()->create([
        'nama' => $data['nama'] ?? 'Anonim',
        'isi' => $data['isi'],
    ]);

    return redirect()->back()->with('success', 'Komentar berhasil ditambahkan!');
}
}
