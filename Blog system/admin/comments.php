<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = $message_type = '';

if (isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action === 'approve') {
        $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([$id]);
        $message = "Comment approved!";
        $message_type = "success";
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE comments SET status='rejected' WHERE id=?")->execute([$id]);
        $message = "Comment rejected!";
        $message_type = "warning";
    } elseif ($action === 'delete') {
        $pdo->prepare("DELETE FROM comments WHERE id=?")->execute([$id]);
        $message = "Comment deleted!";
        $message_type = "danger";
    }
    echo "<script>window.location.href='comments.php';</script>";
    exit;
}

$stmt = $pdo->query("SELECT * FROM comments ORDER BY created_at DESC");
$comments = $stmt->fetchAll();
$total = count($comments);
$pending = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
$approved = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='approved'")->fetchColumn();
$rejected = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='rejected'")->fetchColumn();
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <h1 class="h2 mb-3"><i class="bi bi-chat-dots"></i> Comments Management</h1>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                <?php echo $message; ?><button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">All Comments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Comment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($comments as $c): ?>
                                <tr>
                                    <td><?php echo $c['id']; ?></td>
                                    <td><?php echo htmlspecialchars($c['name']); ?></td>
                                    <td><?php echo htmlspecialchars($c['comment']); ?></td>
                                    <td>
                                        <?php if ($c['status'] == 'approved'): ?><span class="badge bg-success">Approved</span>
                                        <?php elseif ($c['status'] == 'pending'): ?><span class="badge bg-warning">Pending</span>
                                        <?php else: ?><span class="badge bg-danger">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($c['created_at'])); ?></td>
                                    <td>
                                        <?php if ($c['status'] != 'approved'): ?><a href="comments.php?action=approve&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-success">Approve</a><?php endif; ?>
                                        <?php if ($c['status'] != 'rejected'): ?><a href="comments.php?action=reject&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-warning">Reject</a><?php endif; ?>
                                        <a href="comments.php?action=delete&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this comment?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row text-white">
            <div class="col-md-3">
                <div class="card bg-primary p-3">
                    <h4><?php echo $total; ?></h4>
                    <p class="mb-0">Total Comments</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning p-3">
                    <h4><?php echo $pending; ?></h4>
                    <p class="mb-0">Pending</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success p-3">
                    <h4><?php echo $approved; ?></h4>
                    <p class="mb-0">Approved</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger p-3">
                    <h4><?php echo $rejected; ?></h4>
                    <p class="mb-0">Rejected</p>
                </div>
            </div>
        </div>

    </div>
</main>
<?php include 'includes/footer.php'; ?>