<!DOCTYPE html>
<html>
<head>
    <title>Detail Post</title>
</head>
<body>
    <div class="container" style="max-width: 800px; margin: 0 auto; padding: 20px;">
        <a href="{{ route('posts.index') }}" style="display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; transition: background-color 0.3s;">Kembali ke Daftar Post</a>

        <h1 style="color: #333; font-size: 2.5em; margin-bottom: 20px;">Detail Post</h1>
        <p style="font-size: 1.2em; margin-bottom: 10px;"><strong>Judul:</strong> {{ $post->title }}</p>
        <p style="font-size: 1.2em; margin-bottom: 10px;"><strong>Isi:</strong> {{ $post->content }}</p>
        <p style="font-size: 1.2em; margin-bottom: 10px;"><strong>Gambar:</strong></p>
        <img src="{{ $post->image }}" alt="Gambar Post" style="max-width: 300px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">

    </div>
</body>
</html>
