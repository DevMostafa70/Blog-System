<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Edit Article</title>
    <style>
        body {
            direction: ltr;
            text-align: left;
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #04AA6D;
            margin-bottom: 25px;
        }

        form {
            max-width: 500px;
            margin: auto;
            padding: 25px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }

        textarea {
            resize: vertical;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 25px;
        }

        .back-btn {
            background-color: #ae3408;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .back-btn:hover {
            background-color: #8c2907;
        }

        input[type="submit"] {
            background-color: #04AA6D;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            border-radius: 6px;
            font-size: 1rem;
            transition: background-color 0.2s ease;
        }

        input[type="submit"]:hover {
            background-color: #028e57;
        }
    </style>
</head>

<body>

<h2>Edit Article</h2>

<form action="{{ route('post.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="title">Title</label>
    <input type="text" name="title" id="title" value="{{ $data->title }}">

    <label for="content">Content</label>
    <textarea name="content" id="content" rows="6">{{ $data->content }}</textarea>

    <label for="author">Author</label>
    <input type="text" name="author" id="author" value="{{ $data->author }}">

    <!-- أزرار التحكم -->
    <div class="form-actions">
        <a href="{{ route('post.index') }}" class="back-btn">← Back</a>
        <input type="submit" value="Update">
    </div>
</form>

</body>
</html>
