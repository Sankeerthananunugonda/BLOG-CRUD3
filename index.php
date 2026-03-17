<?php
include 'config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$searchEscaped = $conn->real_escape_string($search);

$countSql = "SELECT COUNT(*) AS total 
             FROM posts 
             WHERE title LIKE '%$searchEscaped%' 
             OR content LIKE '%$searchEscaped%'";
$countResult = $conn->query($countSql);
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

$sql = "SELECT posts.*, users.username 
        FROM posts 
        LEFT JOIN users ON posts.user_id = users.id
        WHERE posts.title LIKE '%$searchEscaped%' 
        OR posts.content LIKE '%$searchEscaped%'
        ORDER BY posts.created_at DESC
        LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blog CRUD - Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
            min-height: 100vh;
        }
        .hero {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        .post-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
        .post-card:hover {
            transform: translateY(-4px);
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5">
    <div class="hero mb-4">
        <h1 class="fw-bold text-primary">Welcome to Blog CRUD</h1>
        <p class="text-muted mb-0">Task-3 project with search, pagination, and improved UI.</p>
    </div>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control form-control-lg" placeholder="Search by title or content..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Search</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="row g-4">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-6">
                    <div class="card post-card h-100">
                        <div class="card-body">
                            <h3 class="card-title text-dark"><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p class="text-muted small mb-2">
                                By <?php echo htmlspecialchars($row['username'] ?? 'Unknown'); ?> |
                                <?php echo $row['created_at']; ?>
                            </p>
                            <p class="card-text">
                                <?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 180))); ?>...
                            </p>
                        </div>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']): ?>
                            <div class="card-footer bg-white border-0">
                                <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_post.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?')">Delete</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info rounded-4 shadow-sm">No posts found.</div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="index.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>
</body>
</html>