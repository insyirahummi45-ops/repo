<?php
session_start();
include "db_conn.php";

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$u_id = $_SESSION['user_id'];
$u_role = $_SESSION['role']; 

// 2. Fetch Events
$query = "SELECT * FROM events ORDER BY event_date ASC";
$result = mysqli_query($conn, $query);

// 3. Handle Deletion (Admin Only)
if (isset($_GET['delete']) && $u_role === 'admin') {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM events WHERE id = '$id'");
    header("Location: events.php?msg=Event Deleted");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sports Events - PPST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .event-card { border: none; border-radius: 12px; transition: 0.3s; border-left: 5px solid #0d6efd; }
        .event-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .sidebar-offset { margin-left: 280px; width: calc(100% - 280px); }
        .location-text { color: #dc3545; font-weight: 600; }
        .status-badge { font-size: 0.75rem; }
    </style>
</head>
<body class="d-flex bg-light">
    
    <?php include "sidebar.php"; ?>

    <div class="p-5 sidebar-offset">
        <div class="mb-4">
            <h2 class="fw-bold mb-0">Sports Events</h2>
            <p class="text-muted">Explore upcoming activities at UMS</p>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): 
                    $event_id = $row['id'];
                    
                    // Fetch registration status for the student
                    $reg_query = mysqli_query($conn, "SELECT status FROM registrations WHERE user_id = '$u_id' AND event_id = '$event_id'");
                    $reg_data = mysqli_fetch_assoc($reg_query);
                    $current_status = $reg_data['status'] ?? 'None';
                ?>
                    <div class="col-md-6">
                        <div class="card event-card shadow-sm p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h4 class="fw-bold mb-1 text-uppercase text-dark"><?= htmlspecialchars($row['event_name']); ?></h4>
                                    
                                    <div class="location-text small mb-2">
                                        <i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($row['location'] ?? 'Location TBC'); ?>
                                    </div>

                                    <p class="text-muted small mb-3">
                                        <i class="bi bi-calendar-event me-1"></i> <?= date('d M Y', strtotime($row['event_date'])); ?>
                                    </p>
                                    
                                    <span class="badge bg-info text-dark p-2 px-3">
                                        <i class="bi bi-star-fill me-1"></i> <?= $row['points']; ?> Merit Points
                                    </span>
                                </div>

                                <div class="text-end d-flex flex-column gap-2 ms-3">
                                    <?php if ($u_role === 'student'): ?>
                                        
                                        <?php if ($current_status === 'None'): ?>
                                            <a href="join_event.php?id=<?= $event_id; ?>" class="btn btn-primary px-4 fw-bold">Join Event</a>
                                        
                                        <?php elseif ($current_status === 'Registered'): ?>
                                            <a href="claim_merit.php?id=<?= $event_id; ?>" class="btn btn-warning px-4 fw-bold text-dark shadow-sm">Claim Merit</a>
                                            <span class="text-muted small italic mt-1" style="font-size: 0.65rem;">Registered - Provide code at venue</span>
                                        
                                        <?php elseif ($current_status === 'Approved'): ?>
                                            <button class="btn btn-success px-4 fw-bold" disabled>
                                                <i class="bi bi-check-circle"></i> Merit Earned
                                            </button>
                                        <?php endif; ?>

                                    <?php else: ?>
                                        <a href="events.php?delete=<?= $event_id; ?>" 
                                           class="btn btn-outline-danger btn-sm" 
                                           onclick="return confirm('Delete this event permanently?')">
                                           <i class="bi bi-trash me-1"></i> Delete
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/11516/11516088.png" width="100" class="mb-3 opacity-50">
                    <p class="text-muted fs-5">No upcoming events scheduled at this time.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>