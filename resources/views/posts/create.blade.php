<!DOCTYPE html>
<html>
<head>
    <title>Tambah Post</title>
</head>
<body>
    <div class="container">
        <a href="{{ route('posts.index') }}" style="display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 4px; transition: background-color 0.3s;">Kembali ke Daftar Post</a>

        <h1>Tambah Post</h1>
        
        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="post-form">
            @csrf
            <div class="form-group">
                <label for="title" class="form-label">Judul:</label>
                <input type="text" id="title" name="title" required class="form-input">
            </div>
            
            <div class="form-group">
                <label for="content" class="form-label">Isi:</label>
                <textarea id="content" name="content" required rows="5" class="form-textarea"></textarea>
            </div>
            
            <div class="form-group">
                <label for="image" class="form-label">Gambar:</label>
                <input type="file" id="image" name="image" class="form-file">
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn-submit">Simpan</button>
            </div>
        </form>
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
        .post-form {
            /* max-width: 600px; */
            margin: 20px auto;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-file {
            display: block;
            margin-top: 5px;
        }

        .btn-submit {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .btn-submit:hover {
            background-color: #45a049;
        }
    </style>