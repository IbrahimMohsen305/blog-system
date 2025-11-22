<?php
require_once '../../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

if (!isset($_GET['id'])) {
    header("Location: posts.php");
    exit;
}
$post_id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();
if (!$post) {
    echo "<script>alert('Post not found');location.href='posts.php';</script>";
    exit;
}

$message = $message_type = '';

if (isset($_POST['update_post'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = (int)$_POST['category_id'];
    $status = $_POST['status'] ?? 'draft';

    $image = $post['image'];
    if (!empty($_FILES['image']['name'])) {
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/$fileName");
        $image = $fileName;
    }

    $pdo->prepare("UPDATE posts SET title=?, content=?, image=?, category_id=?, status=?, updated_at=NOW() WHERE id=?")
        ->execute([$title, $content, $image, $category_id, $status, $post_id]);

    echo "<script>window.location.href='posts.php';</script>";
    exit;
}

$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <h1 class="h2 mb-3"><i class="bi bi-pencil-square"></i> Edit Post</h1>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Post</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($post['title']); ?>">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Content</label>
                        <textarea name="content" rows="8" class="form-control" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <?php foreach ($cats as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $post['category_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?php echo $post['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo $post['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Featured Image (leave empty to keep)</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <?php if (!empty($post['image'])): ?>
                            <label class="form-label">Current Image</label><br>
                            <img src="../uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="" style="max-width:120px;" class="rounded">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-12">
                        <button name="update_post" class="btn btn-warning w-100">Update Post</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</main>
<?php include 'includes/footer.php'; ?>