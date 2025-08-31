<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إضافة مقال</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: right;
            background-color: #f9f9f9;
            padding: 40px;
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        form {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border: 1px solid #ccc;
            border-radius: 8px;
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

        input[type="submit"] {
            background-color: #04AA6D;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 25px;
            cursor: pointer;
            font-size: 1rem;
            border-radius: 6px;
        }

        input[type="submit"]:hover {
            background-color: #028e57;
        }
    </style>
</head>

<body>

    <h2>إضافة مقال جديد</h2>

    <form action="{{ route('post.store') }}" method="POST">
        @csrf

        <label for="title">العنوان</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}">
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="content">المحتوى</label>
        <textarea name="content" id="content" rows="6">{{ old('content') }}</textarea>
        @error('content')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="author">الكاتب</label>
        <input type="text" name="author" id="author" value="{{ old('author') }}">
        @error('author')
            <div class="error">{{ $message }}</div>
        @enderror

        <input type="submit" value="إضافة المقال">
    </form>

</body>

</html>
