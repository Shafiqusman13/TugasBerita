@extends('layouts.main')

@section('container')
<div class="container mt-5">
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="card-title text-primary">{{ $news->judul }}</h2>
            <p class="text-muted">
                Oleh: {{ $news->wartawan->nama ?? 'Tidak diketahui' }} |
                Dipublikasikan: {{ $news->created_at->format('d M Y') }}
            </p>
            <hr>
            <p style="text-align: justify;">{{ $news->isi }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="text-primary mb-3">Komentar</h5>
                    @forelse ($news->komentar as $komen)
                        <div class="border rounded p-2 mb-2">
                            <strong>{{ $komen->nama ?? 'Anonim' }}</strong><br>
                            {{ $komen->isi }}
                        </div>
                    @empty
                        <p class="text-muted">Belum ada komentar.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="text-primary mb-3">Tambah Komentar</h5>
                    <form action="{{ route('news.addComment', $news->id) }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Komentar</label>
        <textarea name="isi" class="form-control" rows="3" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary w-100">Kirim</button>
</form>

                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('news.index') }}" class="btn btn-secondary">← Kembali ke daftar berita</a>
    </div>
</div>
@endsection
