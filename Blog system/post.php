<?php
require_once 'config/database.php';
$post_id = $_GET['id'] ?? 0;

// Fetch post
$stmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name 
    FROM posts p 
    JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ? AND p.status = 'published'
");
$stmt->execute([$post_id]);
$post = $stmt->fetch();
if (!$post) die("Post not found!");

// Increase views
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);

// Handle comments
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $comment = $_POST['comment'];
    if ($name && $email && $comment) {
        $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)")
            ->execute([$post_id, $name, $email, $comment]);
    }
}

// Fetch approved comments
$comments_stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$comments_stmt->execute([$post_id]);
$comments = $comments_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?></title>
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

        .post-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            padding: 2rem;
        }

        .post-card img {
            border-radius: 8px;
            max-width: 100%;
            margin-bottom: 1rem;
        }

        .post-card h1 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            display: inline-block;
            padding-bottom: 5px;
            margin-bottom: 1rem;
        }

        .post-meta {
            color: #555;
            margin-bottom: 1rem;
        }

        .comment-card {
            background: #f1f1f1;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .comment-form textarea,
        .comment-form input {
            border-radius: 8px;
            border: 1px solid #007bff;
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
        <div class="post-card">
            <h1><?php echo htmlspecialchars($post['title']); ?></h1>
            <div class="post-meta">
                <?php echo date('F j, Y', strtotime($post['created_at'])); ?> •
                <?php echo htmlspecialchars($post['category_name']); ?> •
                Views: <?php echo $post['views']; ?>
            </div>

            <?php if (!empty($post['image'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="">
            <?php endif; ?>

            <div class="mb-5"><?php echo nl2br($post['content']); ?></div>

            <!-- Comments Section -->
            <h3 class="mb-4">Comments</h3>
            <form method="POST" class="mb-4 comment-form">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                    </div>
                </div>
                <textarea name="comment" class="form-control mb-2" rows="4" placeholder="Your Comment" required></textarea>
                <button type="submit" class="btn btn-outline-primary w-100">Post Comment</button>
            </form>

            <?php foreach ($comments as $comment): ?>
                <div class="comment-card">
                    <strong><?php echo htmlspecialchars($comment['name']); ?></strong>
                    <small class="text-muted"> - <?php echo date('F j, Y', strtotime($comment['created_at'])); ?></small>
                    <p class="mb-0"><?php echo htmlspecialchars($comment['comment']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer>
        &copy; <?php echo date('Y'); ?> My Blog
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>