<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Add New Article</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: ltr;
            text-align: left;
            background-color: #f9f9f9;
            padding: 40px;
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #04AA6D;
        }

        form {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            font-weight: bold;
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

        .error {
            color: red;
            font-size: 0.9rem;
            margin-top: 5px;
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
            font-size: 1rem;
            border-radius: 6px;
            transition: background-color 0.2s ease;
        }

        input[type="submit"]:hover {
            background-color: #028e57;
        }
    </style>
</head>

<body>

    <h2>Add New Article</h2>

    <form action="{{ route('post.store') }}" method="POST">
        @csrf

        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}">
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="content">Content</label>
        <textarea name="content" id="content" rows="6">{{ old('content') }}</textarea>
        @error('content')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="author">Author</label>
        <input type="text" name="author" id="author" value="{{ old('author') }}">
        @error('author')
            <div class="error">{{ $message }}</div>
        @enderror

        <!-- أزرار التحكم -->
        <div class="form-actions">
            <a href="{{ route('post.index') }}" class="back-btn">← Back</a>
            <input type="submit" value="Add Article">
        </div>
    </form>

</body>

</html>
