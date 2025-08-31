<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل المقال</title>
    <style>
        body {
            direction: rtl;
            text-align: right;
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        form {
            max-width: 500px;
            margin: auto;
            padding: 25px;
            background: #fdfdfd;
            border: 1px solid #ddd;
            border-radius: 8px;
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

        input[type="submit"] {
            background-color: #04AA6D;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 25px;
            cursor: pointer;
            border-radius: 6px;
            font-size: 1rem;
        }

        input[type="submit"]:hover {
            background-color: #028e57;
        }
    </style>
</head>

<body>

<h2>تعديل المقال</h2>

<form action="{{ route('post.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="title">العنوان</label>
    <input type="text" name="title" id="title" value="{{ $data->title }}">

    <label for="content">المحتوى</label>
    <textarea name="content" id="content" rows="6">{{ $data->content }}</textarea>

    <label for="author">الكاتب</label>
    <input type="text" name="author" id="author" value="{{ $data->author }}">

    <input type="submit" value="تحديث">
</form>

</body>
</html>
