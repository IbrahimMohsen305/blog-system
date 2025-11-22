<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = $message_type = '';

if (isset($_GET['del_id'])) {
    $del_id = (int)$_GET['del_id'];
    $pdo->prepare("DELETE FROM posts WHERE id=?")->execute([$del_id]);
    echo "<script>window.location.href='posts.php';</script>";
    exit;
}

// fetch posts with category name
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM posts p JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
$posts = $stmt->fetchAll();
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2"><i class="bi bi-file-text"></i> Posts Management</h1>
            <a href="addpost.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add New Post</a>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">All Posts</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($posts as $p): ?>
                                <tr>
                                    <td><?php echo $p['id']; ?></td>
                                    <td><?php echo htmlspecialchars($p['title']); ?></td>
                                    <td><?php echo htmlspecialchars($p['category_name']); ?></td>
                                    <td><?php echo $p['status'] === 'published' ? '<span class="badge bg-success">Published</span>' : '<span class="badge bg-secondary">Draft</span>'; ?></td>
                                    <td><?php echo $p['views']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($p['created_at'])); ?></td>
                                    <td>
                                        <a href="editpost.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="posts.php?del_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</main>
<?php include 'includes/footer.php'; ?>