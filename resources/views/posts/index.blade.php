<!DOCTYPE html>
<html>
<head>
    <title>Daftar Post</title>
</head>
<body>
    <div class="container">
        <h1>Daftar Post</h1>
        {{-- <a href="{{ route('posts.create') }}" class="btn-add">Tambah Post Baru</a> --}}
        <a href="{{ route('posts.create') }}" class="btn-add">Tambah Post Baru</a>
        
        <ul class="post-list">
            @foreach($posts as $post)
                <li class="post-item">
                    <a href="{{ route('posts.show', $post) }}" class="post-title">{{ $post->title }}</a>
                    <a href=#" class="edit-btn">Edit</a>
                    {{-- <a href="{{ route('posts.edit', $post) }}" class="edit-btn">Edit</a> --}}
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>

<style>
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        .btn-add {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .post-list {
            list-style: none;
            padding: 0;
        }
        .post-item {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .post-title {
            color: #2c3e50;
            text-decoration: none;
            font-size: 18px;
        }
        .edit-btn {
            padding: 5px 15px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 3px;
        }
</style>