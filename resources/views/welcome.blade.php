<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <style>
        #customers {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #customers td, #customers th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #customers tr:nth-child(even) { background-color: #f2f2f2; }
        #customers tr:hover { background-color: #ddd; }

        #customers th {
            padding: 12px;
            text-align: left;
            background-color: #04AA6D;
            color: white;
        }

        .button {
            background-color: #ae3408;
            border: none;
            color: white;
            padding: 10px 5px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            float: right;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <h1 style="text-align: center">Simple Blog Management</h1>

    <a href="{{ route('post.create') }}" class="button">Add New</a>

    <table id="customers">
        <tr>
            <th style="text-align: center">Title</th>
            <th style="text-align: center">Content</th>
            <th style="text-align: center">Author</th>
            <th style="text-align: center">Created At</th>
            <th style="text-align: center">Actions</th>
        </tr>

        @if (isset($data) && !empty($data))
            @foreach ($data as $info)
                <tr>
                    <td style="text-align: center">{{ $info->title }}</td>
                    <td style="text-align: center">{{ Str::words($info->content, 5, '...') }}</td>
                    <td style="text-align: center">{{ $info->author }}</td>
                    <td style="text-align: center">{{ $info->created_at }}</td>
                    <td style="text-align: center">
                        <a href="{{ route('post.edit', $info->id) }}" class="button"
                           style="background-color: #04AA6D; padding:10px;">Edit</a>

                        <a href="{{ route('post.show', $info->id) }}" class="button"
                           style="background-color: red; padding:10px;">View</a>
                    </td>
                </tr>
            @endforeach
        @else
            <tr><td colspan="5" style="text-align:center">No data available.</td></tr>
        @endif
    </table>

</body>
</html>
