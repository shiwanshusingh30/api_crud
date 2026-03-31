<!DOCTYPE html>
<html>

<head>
    <title>Add Post</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .form-wrapper {
            max-width: 600px;
            margin: 60px auto;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: #4CAF50;
            color: #fff;
            font-weight: 500;
            font-size: 18px;
            border-radius: 12px 12px 0 0;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #4CAF50;
        }

        .btn-success {
            background: #4CAF50;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-success:hover {
            background: #43a047;
        }

        .btn-secondary {
            border-radius: 8px;
        }

        textarea {
            min-height: 120px;
            resize: none;
        }
    </style>
</head>

<body>

    <div class="form-wrapper">
        <div class="card">

            <div class="card-header">
                Add New Post
            </div>

            <div class="card-body">

                <form id="postForm">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" id="title" class="form-control" placeholder="Enter post title" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea id="content" class="form-control" placeholder="Write your content here..."
                            required></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('home') }}" class="btn btn-secondary">← Back</a>
                        <button type="submit" class="btn btn-success">Submit Post</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('postForm').addEventListener('submit', function (e) {
            e.preventDefault();

            fetch('/api/v1/posts', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    title: document.getElementById('title').value,
                    content: document.getElementById('content').value
                })
            })
                .then(res => res.json())
                .then(() => {
                    window.location.href = "{{ route('home') }}?success=1";
                });
        });
    </script>

</body>

</html>