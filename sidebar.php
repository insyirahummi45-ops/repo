<?php
// Ensure session is active before accessing $_SESSION variables
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "db_conn.php";

$current_user_id = $_SESSION['user_id'];
$sidebar_query = mysqli_query($conn, "SELECT profile_pic, username FROM users WHERE id = '$current_user_id'");
$sidebar_user = mysqli_fetch_assoc($sidebar_query);
$display_pic = $sidebar_user['profile_pic'] ?? 'default.png';
?>

<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark shadow" 
     style="width: 280px; height: 100vh; position: fixed; overflow-y: auto; overflow-x: hidden;">
    
    <div class="text-center mb-2">
        <span class="fs-4 fw-bold">PPST Sports</span>
        <div class="small text-muted text-uppercase" style="font-size: 0.65rem;">Universiti Malaysia Sabah</div>
    </div>
    <hr>
    
    <div class="text-center mb-3">
        <img src="uploads/<?= $display_pic; ?>" class="rounded-circle border border-2 border-primary mb-2" width="70" height="70" style="object-fit: cover;">
        <div class="fw-bold small"><?= $_SESSION['username']; ?></div>
        <div class="text-muted" style="font-size: 0.7rem;"><?= $sidebar_user['username']; ?></div>
        <div class="badge bg-secondary mt-1" style="font-size: 0.6rem;"><?= strtoupper($_SESSION['role']); ?></div>
    </div>
    <hr>

    <ul class="nav nav-pills flex-column mb-auto">
        <li><a href="index.php" class="nav-link text-white small mb-1">🏠 Dashboard</a></li>
        <li><a href="events.php" class="nav-link text-white small mb-1">⚽ Sports Events</a></li>
        
        <?php if ($_SESSION['role'] !== 'admin'): ?>
            <li><a href="participation_log.php" class="nav-link text-white small mb-1">📋 My Participation</a></li>
        <?php endif; ?>
        
        <li><a href="lifestyle.php" class="nav-link text-white small mb-1">💡 Lifestyle Tips</a></li>
        <li><a href="profile.php" class="nav-link text-white small mb-1">👤 My Profile</a></li>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="mt-3 mb-2 ps-3 text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Admin Control</div>
            <li><a href="manage_registrations.php" class="nav-link text-success small mb-1">✅ Verify Merits</a></li>
            <li><a href="manage_events.php" class="nav-link text-primary small mb-1">⚙️ Manage Events</a></li>
            <li><a href="manage_students.php" class="nav-link text-info small mb-1">👥 Student Directory</a></li>
            <li><a href="admin_report.php" class="nav-link text-warning small mb-1">📊 System Report</a></li>
        <?php endif; ?>
    </ul>
    
    <hr>
    <a href="logout.php" class="btn btn-outline-danger btn-sm w-100 mb-3">Sign Out</a>
</div>