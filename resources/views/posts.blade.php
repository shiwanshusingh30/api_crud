<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 40px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-primary {
            background: #4CAF50;
            color: #fff;
        }

        .btn-primary:hover {
            background: #45a049;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .alert-success {
            background: #e6f9ed;
            color: #1b7e3c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 8px;
        }

        thead {
            background: #4CAF50;
            color: white;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
        }

        tbody tr {
            border-bottom: 1px solid #eee;
            transition: 0.2s;
        }

        tbody tr:hover {
            background: #f9f9f9;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            th,
            td {
                padding: 10px;
                font-size: 13px;
            }

            .btn {
                padding: 8px 14px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="top-bar">
            <h2>All Posts</h2>

            <a href="{{ route('posts.create') }}">
                <button class="btn btn-primary">+ Add Post</button>
            </a>
        </div>

        @if(request('success'))
            <div class="alert alert-success">
                Post created successfully
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Content</th>
                </tr>
            </thead>

            <tbody id="postTable">
                <tr>
                    <td colspan="3" class="loading">Loading...</td>
                </tr>
            </tbody>
        </table>

    </div>

    <script>
        fetch('/api/v1/posts')
            .then(res => res.json())
            .then(data => {

                let html = '';

                data.data.forEach(post => {
                    html += `
                        <tr>
                            <td>${post.id}</td>
                            <td>${post.title}</td>
                            <td>${post.content}</td>
                        </tr>
                    `;
                });

                document.getElementById('postTable').innerHTML = html;
            });
    </script>

</body>

</html>