<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// حذف المنشور
if (isset($_GET['delete_id'])) {
    $deleteId = (int) $_GET['delete_id'];
    $deleteQuery = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $deleteQuery->execute([$deleteId]);
    header('Location: posts.php');
    exit;
}

// جلب جميع المنشورات
$getPostsQuery = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
$allPosts = $getPostsQuery->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
            <h1 class="h2"><i class="bi bi-file-text"></i> Posts Management</h1>
            <a href="addpost.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Post</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">All Posts</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category ID</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allPosts as $singlePost): ?>
                            <tr>
                                <td><?php echo $singlePost['id']; ?></td>
                                <td><?php echo $singlePost['title']; ?></td>
                                <td><?php echo $singlePost['category_id']; ?></td>
                                <td>
                                    <?php echo $singlePost['status'] === 'published'
                                        ? '<span class="badge bg-success">Published</span>'
                                        : '<span class="badge bg-secondary">Draft</span>'; ?>
                                </td>
                                <td><?php echo $singlePost['views']; ?></td>
                                <td><?php echo date('M j, Y', strtotime($singlePost['created_at'])); ?></td>
                                <td>
                                    <a href="editpost.php?id=<?php echo $singlePost['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="posts.php?delete_id=<?php echo $singlePost['id']; ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this post?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
