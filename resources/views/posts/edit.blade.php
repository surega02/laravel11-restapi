<!DOCTYPE html>
<html>
<head>
    <title>Detail Post</title>
</head>
<body>
    <div class="container">
        <h1>Detail Post</h1>
        <p>Judul: {{ $post->title }}</p>
        <p>Isi: {{ $post->content }}</p>
        <p>Gambar:</p>
        <img src="{{ asset('storage/' . $post->image) }}" alt="Gambar Post" style="max-width: 300px;">
    </div>
</body>
</html>
