<?php 
session_start();
include "db_conn.php"; //

if ($_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }

// Handle Approval
if (isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];
    mysqli_query($conn, "UPDATE registrations SET status = 'Approved' WHERE id = '$id'");
    header("Location: manage_attendance.php?success=Points awarded!");
}

// Get all pending requests
$query = "SELECT registrations.id, users.full_name, users.username, events.event_name 
          FROM registrations 
          JOIN users ON registrations.user_id = users.id 
          JOIN events ON registrations.event_id = events.id 
          WHERE registrations.status = 'Pending'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Attendance - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex bg-light">
    <?php include "sidebar.php"; ?>
    <div class="p-5" style="margin-left: 280px; width: 100%;">
        <h2 class="mb-4">Verify Event Attendance</h2>
        <div class="card shadow-sm border-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Student Name</th>
                        <th>Matrix</th>
                        <th>Sport</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['full_name']; ?></td>
                            <td><?= $row['username']; ?></td>
                            <td><?= $row['event_name']; ?></td>
                            <td>
                                <a href="manage_attendance.php?approve_id=<?= $row['id']; ?>" class="btn btn-sm btn-success">Confirm Attendance</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>