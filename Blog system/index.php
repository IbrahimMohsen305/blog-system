<?php
require_once 'config/database.php';
$posts = $pdo->query("SELECT p.*, c.name as category_name FROM posts p JOIN categories c ON p.category_id=c.id WHERE p.status='published' ORDER BY p.created_at DESC")->fetchAll();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }

        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: #007bff !important;
            font-size: 1.5rem;
        }

        h1 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            display: inline-block;
            padding-bottom: 5px;
        }

        .post-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            padding: 1rem;
        }

        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
        }

        .post-card img {
            border-radius: 8px;
            object-fit: cover;
            max-width: 100%;
        }

        .post-card h4 {
            color: #007bff;
        }

        .post-card p {
            color: #555;
        }

        .btn-outline-primary {
            border-color: #007bff;
            color: #007bff;
        }

        .btn-outline-primary:hover {
            background-color: #007bff;
            color: #fff;
        }

        footer {
            background-color: #fff;
            color: #007bff;
            text-align: center;
            padding: 1rem 0;
            margin-top: 3rem;
            border-top: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">My Blog</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="mb-4">Latest Posts</h1>
        <?php foreach ($posts as $post): ?>
            <div class="post-card d-flex p-3 mb-4 align-items-start">
                <?php if (!empty($post['image'])): ?>
                    <div class="flex-shrink-0 me-4">
                        <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" width="200" height="120" alt="">
                    </div>
                <?php endif; ?>
                <div class="flex-grow-1">
                    <h4><?php echo htmlspecialchars($post['title']); ?></h4>
                    <p class="text-muted mb-2"><?php echo date('F j, Y', strtotime($post['created_at'])); ?> • <?php echo htmlspecialchars($post['category_name']); ?></p>
                    <p class="mb-3"><?php echo substr(strip_tags($post['content']), 0, 200) . '...'; ?></p>
                    <a href="post.php?id=<?php echo $post['id']; ?>" class="btn btn-outline-primary btn-sm">Read More</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <footer>
        &copy; <?php echo date('Y'); ?> My Blog
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>