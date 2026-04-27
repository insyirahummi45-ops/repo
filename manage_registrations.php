<?php
session_start();
include "db_conn.php";

// 1. Admin Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Action: Handle Revoke/Delete
if (isset($_GET['revoke'])) {
    $reg_id = mysqli_real_escape_string($conn, $_GET['revoke']);
    mysqli_query($conn, "DELETE FROM registrations WHERE id = '$reg_id'");
    header("Location: manage_registrations.php?msg=Participation record removed.");
    exit();
}

// 3. Fetch all registrations (both RSVP'd and Attended)
// We join with the users and events tables to get the full picture
$query = "SELECT r.id, u.full_name, u.username, e.event_name, e.points, r.status, r.date_joined 
          FROM registrations r
          JOIN users u ON r.user_id = u.id 
          JOIN events e ON r.event_id = e.id 
          ORDER BY r.date_joined DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verification Dashboard - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar-offset { margin-left: 280px; width: calc(100% - 280px); }
        .table-hover tbody tr:hover { background-color: rgba(13, 110, 253, 0.05); }
    </style>
</head>
<body class="d-flex bg-light">
    
    <?php include "sidebar.php"; ?>

    <div class="p-5 sidebar-offset">
        <h2 class="fw-bold mb-1">Merit Verification Dashboard</h2>
        <p class="text-muted mb-4">Tracking student interest (RSVP) and attendance verification (Secret Code).</p>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-info alert-dismissible fade show"><?= htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">Student Details</th>
                            <th>Activity</th>
                            <th>Status</th>
                            <th>Merit Status</th>
                            <th class="text-center">Audit Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold"><?= strtoupper($row['full_name']); ?></div>
                                    <div class="small text-muted"><?= $row['username']; ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= $row['event_name']; ?></div>
                                    <div class="small text-muted" style="font-size: 0.7rem;">
                                        Joined: <?= date('d M, h:i A', strtotime($row['date_joined'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'Registered'): ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> RSVP'd</span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><i class="bi bi-patch-check-fill"></i> Attended</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'Approved'): ?>
                                        <span class="text-success fw-bold">+ <?= $row['points']; ?> Points</span>
                                    <?php else: ?>
                                        <span class="text-muted small italic">Pending Attendance</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="manage_registrations.php?revoke=<?= $row['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Remove this record? This cannot be undone.')">
                                        <i class="bi bi-trash"></i> Remove
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/11516/11516088.png" width="80" class="mb-3 opacity-50"><br>
                                    <p class="text-muted">No student registration records found.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>