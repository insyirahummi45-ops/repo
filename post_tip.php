<?php
session_start();
include "db_conn.php"; //

if (isset($_POST['post_tip']) && $_SESSION['role'] === 'admin') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $sql = "INSERT INTO tips (title, category, content) VALUES ('$title', '$category', '$content')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: lifestyle.php?success=Tip published!");
    } else {
        header("Location: lifestyle.php?error=Failed to publish.");
    }
} else {
    header("Location: index.php");
}
?>