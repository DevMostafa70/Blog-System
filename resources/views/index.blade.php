<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Simple Blog Management</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 40px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* ===== Title ===== */
        h1 {
            text-align: center;
            color: #04AA6D;
            margin-bottom: 25px;
            font-size: 28px;
        }

        /* ===== Container ===== */
        .container {
            width: 90%;
            max-width: 1100px;
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* ===== Add Button ===== */
        .add-btn {
            position: absolute;
            top: 25px;
            right: 25px;
            background-color: #ae3408;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .add-btn:hover {
            background-color: #8c2907;
        }

        /* ===== Grid Layout ===== */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        /* ===== Card Design ===== */
        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s ease;
            text-align: left;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h2 {
            font-size: 20px;
            color: #04AA6D;
            margin-bottom: 10px;
        }

        .card p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .meta {
            font-size: 14px;
            color: #777;
            margin-bottom: 15px;
        }

        /* ===== Buttons inside card ===== */
        .actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .button {
            border: none;
            color: white;
            padding: 9px 15px;
            text-decoration: none;
            font-size: 14px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease;
            width: 48%;
            text-align: center;
        }

        .view {
            background-color: #e63946;
        }

        .view:hover {
            background-color: #c82333;
        }

        .edit {
            background-color: #04AA6D;
        }

        .edit:hover {
            background-color: #038d5a;
        }

        /* ===== Empty State ===== */
        .empty {
            text-align: center;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            color: #666;
        }

    </style>
</head>
<body>

    <!-- العنوان خارج الصندوق -->
    <h1>Simple Blog Management</h1>

    <div class="container">
        <a href="{{ route('post.create') }}" class="add-btn">+ Add New</a>

        @if (isset($data) && count($data))
            <div class="cards-container">
                @foreach ($data as $info)
                    <div class="card">
                        <h2>{{ $info->title }}</h2>
                        <p>{{ Str::words($info->content, 20, '...') }}</p>
                        <div class="meta">
                            <strong>Author:</strong> {{ $info->author }}<br>
                            <strong>Created:</strong> {{ $info->created_at }}
                        </div>
                        <div class="actions">
                            <a href="{{ route('post.show', $info->id) }}" class="button view">View</a>
                            <a href="{{ route('post.edit', $info->id) }}" class="button edit">Edit</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty">
                No posts available yet.
            </div>
        @endif
    </div>

</body>
</html>
