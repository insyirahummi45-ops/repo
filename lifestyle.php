<?php
session_start();
include "db_conn.php";

// 1. Security Check: Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$u_role = $_SESSION['role'];

// 2. DELETE LOGIC: Only executes if Admin clicks 'Delete Tip'
if (isset($_GET['delete']) && $u_role === 'admin') {
    $tip_id = mysqli_real_escape_string($conn, $_GET['delete']);
    
    $delete_query = "DELETE FROM lifestyle_tips WHERE id = '$tip_id'";
    if (mysqli_query($conn, $delete_query)) {
        // Redirect to refresh the list and show a clean URL
        header("Location: lifestyle.php?msg=Tip Deleted Successfully");
        exit();
    }
}

// 3. FETCH TIPS: Get all tips from the database
$query = "SELECT * FROM lifestyle_tips ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lifestyle & Tips - PPST Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar-offset { margin-left: 280px; width: calc(100% - 280px); }
        .tip-card { border: none; border-radius: 20px; transition: 0.3s; }
        .tip-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="d-flex bg-light">
    
    <?php include "sidebar.php"; ?>

    <div class="p-5 sidebar-offset">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold mb-1">Student Lifestyle & Success Tips</h1>
                <p class="text-muted">Academic and wellness advice for the PPST cohort.</p>
            </div>
            <?php if ($u_role === 'admin'): ?>
                <a href="add_tip.php" class="btn btn-primary rounded-pill px-4 fw-bold">+ Post Tip</a>
            <?php endif; ?>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success py-2 small mb-4"><?= $_GET['msg']; ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-4">
                        <div class="card tip-card shadow-sm p-4 h-100">
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill mb-3 w-25 small" style="font-size: 0.7rem;">
                                <?= $row['category'] ?? 'Tip'; ?>
                            </span>
                            
                            <h5 class="fw-bold mb-2"><?= $row['title']; ?></h5>
                            <p class="text-muted small mb-4"><?= $row['content']; ?></p>
                            
                            <hr class="opacity-25">
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted" style="font-size: 0.65rem;">
                                    Posted on: <?= date('d M Y', strtotime($row['created_at'] ?? 'now')); ?>
                                </small>
                                
                                <?php if ($u_role === 'admin'): ?>
                                    <a href="lifestyle.php?delete=<?= $row['id']; ?>" 
                                       class="text-danger small text-decoration-none fw-bold" 
                                       onclick="return confirm('Confirm deletion of this tip?')">
                                       Delete Tip
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No tips have been shared yet. Check back later!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>