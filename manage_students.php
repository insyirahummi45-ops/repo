<?php
session_start();
include "db_conn.php"; // Uses your current connection file

// 1. SECURITY: Only allow Admin to see the full student list
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. SEARCH LOGIC: Allows Admin to search by Name or Matrix Number
$search_query = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $search_query = " AND (full_name LIKE '%$search%' OR username LIKE '%$search%')";
}

// 3. FETCH DATA: Joins users with registrations to show total merit at a glance
$query = "SELECT users.id, users.username, users.full_name, users.is_activated,
          (SELECT SUM(events.points) FROM registrations 
           JOIN events ON registrations.event_id = events.id 
           WHERE registrations.user_id = users.id AND registrations.status = 'Approved') as total_merit
          FROM users 
          WHERE role = 'student' $search_query 
          ORDER BY username ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Directory - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex bg-light">
    
    <?php include "sidebar.php"; // Keeps your existing sidebar navigation ?>

    <div class="p-5" style="margin-left: 280px; width: 100%;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Student Directory</h2>
            <span class="badge bg-dark fs-6"><?= mysqli_num_rows($result); ?> Students Total</span>
        </div>

        <div class="card shadow-sm border-0 p-3 mb-4">
            <form method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search by name or matrix number..." value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                <button type="submit" class="btn btn-primary px-4">Search</button>
                <?php if(isset($_GET['search'])): ?>
                    <a href="manage_students.php" class="btn btn-outline-secondary ms-2">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card shadow-sm border-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Matrix No</th>
                        <th>Full Name</th>
                        <th class="text-center">Account Status</th>
                        <th class="text-center">Total Merit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4"><code><?= $row['username']; ?></code></td>
                            <td class="fw-bold"><?= strtoupper($row['full_name']); ?></td>
                            <td class="text-center">
                                <?php if($row['is_activated'] == 1): ?>
                                    <span class="badge bg-success">Registered</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Not Yet Registered</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark px-3"><?= ($row['total_merit'] > 0) ? $row['total_merit'] : '0'; ?> pts</span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted">No students found matching your search.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>