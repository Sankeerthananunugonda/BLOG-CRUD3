<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    die("Invalid post ID");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Post not found");
}

$post = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $update = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $update->bind_param("ssi", $title, $content, $id);

    if ($update->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error updating post";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #f0f9ff, #e0e7ff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container{
            width: 100%;
            max-width: 550px;
            background: #ffffff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        h2{
            text-align: center;
            margin-bottom: 25px;
            color: #1e3a8a;
            font-size: 32px;
        }

        .form-group{
            margin-bottom: 20px;
        }

        label{
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #374151;
            font-size: 16px;
        }

        input[type="text"],
        textarea{
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            transition: 0.3s ease;
            background: #f8fafc;
        }

        input[type="text"]:focus,
        textarea:focus{
            border-color: #2563eb;
            box-shadow: 0 0 8px rgba(37, 99, 235, 0.2);
            background: #ffffff;
        }

        textarea{
            min-height: 160px;
            resize: vertical;
        }

        .btn{
            width: 100%;
            padding: 13px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
            margin-top: 8px;
        }

        .btn:hover{
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .back-btn{
            display: inline-block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            margin-top: 14px;
            padding: 12px;
            background: #6b7280;
            color: white;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s ease;
        }

        .back-btn:hover{
            background: #4b5563;
        }

        @media (max-width: 600px){
            .container{
                padding: 25px 20px;
            }

            h2{
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Edit Post</h2>

        <form method="POST">
            <div class="form-group">
                <label for="title">Title</label>
                <input 
                    type="text" 
                    id="title"
                    name="title" 
                    value="<?php echo htmlspecialchars($post['title']); ?>" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="content">Content</label>
                <textarea 
                    id="content"
                    name="content" 
                    required
                ><?php echo htmlspecialchars($post['content']); ?></textarea>
            </div>

            <button type="submit" class="btn">Update Post</button>
        </form>

        <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>

</body>
</html>