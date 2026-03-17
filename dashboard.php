<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$username = $_SESSION['username'];

$stmt = $conn->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'navbar.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Welcome, <?php echo htmlspecialchars($username); ?></h2>
            <p class="text-muted">Manage your blog posts here.</p>
        </div>
        <a href="create_post.php" class="btn btn-primary">+ Add New Post</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <div class="row g-4">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-6">
                    <div class="card shadow border-0 rounded-4 h-100">
                        <div class="card-body">
                            <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                            <p class="text-muted small"><?php echo $row['created_at']; ?></p>
                            <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 150))); ?>...</p>
                            <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_post.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?')">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
      <a href="delete.php?id=<?= $row['id'] ?>" 
onclick="return confirm('Are you sure you want to delete this post?')">
Delete
</a>
        <div class="alert alert-info">No posts yet. Create one now.</div>
    <?php endif; ?>
</div>
</body>
</html>