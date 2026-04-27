<?php
session_start();
include "db_conn.php";

// 1. Security: Only Admins can add tips
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: lifestyle.php");
    exit();
}

if (isset($_POST['submit_tip'])) {
    // Sanitize inputs
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    // 2. The INSERT Query: Matches the table we just created
    $sql = "INSERT INTO lifestyle_tips (title, category, content) 
            VALUES ('$title', '$category', '$content')";

    if (mysqli_query($conn, $sql)) {
        header("Location: lifestyle.php?msg=Tip Published Successfully");
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post New Tip - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex bg-light">
    <?php include "sidebar.php"; ?>

    <div class="p-5" style="margin-left: 280px; width: 100%;">
        <div class="card shadow-sm border-0 p-4 mx-auto" style="max-width: 600px;">
            <h3 class="fw-bold mb-4">Post Lifestyle Tip</h3>
            
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. How to stay focused" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Category</label>
                    <select name="category" class="form-select">
                        <option value="Academic">Academic</option>
                        <option value="Health">Health</option>
                        <option value="Motivation">Motivation</option>
                        <option value="Debate">Debate</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Content</label>
                    <textarea name="content" class="form-control" rows="5" placeholder="Write your advice here..." required></textarea>
                </div>
                <button type="submit" name="submit_tip" class="btn btn-primary w-100 fw-bold">Publish Tip</button>
                <a href="lifestyle.php" class="btn btn-link w-100 text-muted mt-2">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>