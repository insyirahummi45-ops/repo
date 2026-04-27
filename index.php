<?php 
session_start();
include "db_conn.php"; 

if (!isset($_SESSION['username'])) { 
    header("Location: login.php"); 
    exit(); 
}

$u_id = $_SESSION['user_id']; 
$u_role = $_SESSION['role'];

// Fetch user data for the welcome message
$u_data = mysqli_query($conn, "SELECT * FROM users WHERE id = '$u_id'");
$user = mysqli_fetch_assoc($u_data);

// --- MODIFIED ADMIN LOGIC ---
if ($u_role === 'admin') {
    $total_master = 635; // The total student directory count
    
    // 1. Blue Box: Activated (Students who have set a password)
    $res_reg = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE is_activated = 1 AND role = 'student'");
    $count_registered = mysqli_fetch_assoc($res_reg)['total'];

    // 2. Gray Box: Unactivated
    $count_unregistered = $total_master - $count_registered;

    // 3. Yellow Box: Pending RSVP (Registered but not yet approved via code)
    $res_pen = mysqli_query($conn, "SELECT COUNT(*) as total FROM registrations WHERE status = 'Registered'");
    $count_pending = mysqli_fetch_assoc($res_pen)['total'];

    $total_events = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM events"));

    // NEW LOGIC: Show only participants with ACTIVATED profiles
    // GROUP BY ensures unique names appear in the recent list
    $recent_users = mysqli_query($conn, "SELECT u.full_name, u.username, r.status 
                                         FROM registrations r
                                         JOIN users u ON r.user_id = u.id 
                                         WHERE u.is_activated = 1 
                                         GROUP BY u.username
                                         ORDER BY r.id DESC LIMIT 5");
} else {
    // Student Logic: Total personal points (Only Approved)
    $points_q = "SELECT SUM(events.points) as total FROM registrations 
                 INNER JOIN events ON registrations.event_id = events.id 
                 WHERE registrations.user_id = '$u_id' AND registrations.status = 'Approved'";
    $points_res = mysqli_query($conn, $points_q);
    $total_points = mysqli_fetch_assoc($points_res)['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - PPST Sports Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .stats-card { border: none; border-radius: 12px; transition: transform 0.2s; }
        .stats-card:hover { transform: translateY(-5px); }
        .main-container { margin-left: 280px; width: calc(100% - 280px); }
    </style>
</head>
<body class="d-flex bg-light">
    
    <?php include "sidebar.php"; ?>
    
    <div class="p-5 main-container">
        
        <div class="mb-4">
            <h2 class="fw-bold mb-0 text-dark">Hello, <?= ($u_role === 'admin') ? 'System Administrator' : $user['full_name']; ?>!</h2>
            <p class="text-muted">Universiti Malaysia Sabah - Sports Participation System</p>
        </div>

        <div class="row g-4">
            <?php if ($u_role === 'admin'): ?>
                <div class="col-md-3">
                    <div class="card stats-card shadow-sm p-4 bg-primary text-white text-center">
                        <h6 class="opacity-75 small fw-bold text-uppercase">Activated Profiles</h6>
                        <h2 class="fw-bold"><?= $count_registered; ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card shadow-sm p-4 bg-secondary text-white text-center">
                        <h6 class="opacity-75 small fw-bold text-uppercase">Unactivated List</h6>
                        <h2 class="fw-bold"><?= $count_unregistered; ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card shadow-sm p-4 bg-warning text-dark text-center">
                        <h6 class="opacity-75 small fw-bold text-uppercase">Pending RSVPs</h6>
                        <h2 class="fw-bold"><?= $count_pending; ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card shadow-sm p-4 bg-dark text-white text-center">
                        <h6 class="opacity-75 small fw-bold text-uppercase">Total Events</h6>
                        <h2 class="fw-bold"><?= $total_events; ?></h2>
                    </div>
                </div>

                <div class="col-md-7 mt-4">
                    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                        <h5 class="fw-bold mb-3"><i class="bi bi-person-check me-2 text-primary"></i>Active Participants</h5>
                        <table class="table table-hover align-middle">
                            <thead class="small text-muted text-uppercase">
                                <tr><th>Name</th><th>Matrix No</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($recent_users) > 0): ?>
                                    <?php while($r = mysqli_fetch_assoc($recent_users)): ?>
                                    <tr>
                                        <td class="small fw-bold text-uppercase"><?= $r['full_name']; ?></td>
                                        <td class="small text-muted"><?= $r['username']; ?></td>
                                        <td>
                                            <?php if($r['status'] === 'Approved'): ?>
                                                <span class="badge bg-success small">Verified</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark small">RSVP'd</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center py-4 text-muted">No activated participants yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-5 bg-dark text-white text-center" style="border-radius: 15px;">
                        <h6 class="opacity-75 text-uppercase small fw-bold">My Approved Merit</h6>
                        <h1 class="display-2 fw-bold"><?= $total_points; ?></h1>
                        <p class="mb-0 small opacity-75">Verified by PPST Sports Bureau</p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="<?= ($u_role === 'admin') ? 'col-md-5' : 'col-md-8'; ?> mt-4">
                <?php include "leaderboard_section.php"; ?>
            </div>
        </div>
    </div>
</body>
</html>