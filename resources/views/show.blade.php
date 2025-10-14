<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>View Article</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: ltr;
            text-align: left;
            padding: 40px;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .field {
            margin-bottom: 15px;
        }

        .field label {
            font-weight: bold;
            color: #555;
        }

        .field p {
            background-color: #f0f0f0;
            padding: 10px;
            border-radius: 6px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background-color: #04AA6D;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back-btn:hover {
            background-color: #028e57;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Article Details</h2>

    <div class="field">
        <label>Title:</label>
        <p>{{ $data->title }}</p>
    </div>

    <div class="field">
        <label>Content:</label>
        <p>{{ $data->content }}</p>
    </div>

    <div class="field">
        <label>Author:</label>
        <p>{{ $data->author }}</p>
    </div>

    <div class="field">
        <label>Created At:</label>
        <p>{{ $data->created_at->translatedFormat('Y/m/d - h:i A') }}</p>
    </div>

    <a href="{{ route('post.index') }}" class="back-btn">⬅ Back to List</a>
</div>

</body>
</html>
