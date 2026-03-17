<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$id = intval($_GET['id']);

/* Check if post exists */
$check = $conn->prepare("SELECT id FROM posts WHERE id=?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    echo "<h3 style='color:red;'>Post not found.</h3>";
    echo "<a href='dashboard.php'>Back to Dashboard</a>";
    exit();
}

/* Delete the post */
$stmt = $conn->prepare("DELETE FROM posts WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<h3 style='color:green;'>Post deleted successfully.</h3>";
} else {
    echo "<h3 style='color:red;'>Error deleting post.</h3>";
}

echo "<br><a href='dashboard.php'>Go back to Dashboard</a>";
?>