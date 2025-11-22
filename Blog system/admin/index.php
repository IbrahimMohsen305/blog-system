<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2"><i class="bi bi-speedometer2"></i> Dashboard Overview</h1>
        </div>

        <?php
        $total_posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
        $total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        $total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
        ?>

        <div class="row g-3">
            <div class="col-md-3">
                <div class="card p-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo $total_posts; ?></h4>
                            <p class="mb-0">Posts</p>
                        </div>
                        <i class="bi bi-file-text fs-1"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo $total_categories; ?></h4>
                            <p class="mb-0">Categories</p>
                        </div>
                        <i class="bi bi-tags fs-1"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo $total_comments; ?></h4>
                            <p class="mb-0">Comments</p>
                        </div>
                        <i class="bi bi-chat-dots fs-1"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
<?php include 'includes/footer.php'; ?>