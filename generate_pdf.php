<?php
session_start();
include "db_conn.php";

// 1. Verification
if (!isset($_SESSION['user_id'])) {
    echo "Please log in first.";
    exit();
}

$u_id = $_SESSION['user_id'];

// 2. Database Fetch
$user_data = mysqli_query($conn, "SELECT * FROM users WHERE id = '$u_id'");
$user = mysqli_fetch_assoc($user_data);

$merit_query = "SELECT events.event_name, events.points, registrations.created_at 
                FROM registrations 
                JOIN events ON registrations.event_id = events.id 
                WHERE registrations.user_id = '$u_id' AND registrations.status = 'Approved'";
$result = mysqli_query($conn, $merit_query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PDF_Report_<?= $user['username']; ?></title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; padding: 40px; line-height: 1.6; color: #333; }
        
        /* Official Header Style */
        .header { text-align: center; border-bottom: 3px solid #003366; margin-bottom: 30px; padding-bottom: 20px; }
        .header img { height: 90px; width: auto; margin-bottom: 15px; }
        .header h2 { margin: 0; color: #003366; letter-spacing: 1px; }
        .header p { margin: 5px 0; font-size: 0.9em; color: #666; font-weight: bold; }
        
        /* Info Section */
        .student-info { margin-bottom: 30px; }
        .student-info p { margin: 5px 0; font-size: 1.1em; }

        /* Table Design */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        th { background-color: #003366; color: white; text-transform: uppercase; font-size: 0.85em; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        
        .total { margin-top: 30px; font-weight: bold; font-size: 1.3em; text-align: right; color: #003366; border-top: 2px solid #eee; padding-top: 10px; }
        
        /* Print and Button Styles */
        .controls { margin-bottom: 30px; display: flex; align-items: center; }
        @media print { .no-print { display: none !important; } body { padding: 0; } }
    </style>
</head>
<body>

    <div class="no-print controls">
        <button onclick="window.print()" style="padding: 10px 20px; background: #003366; color: white; border: none; cursor: pointer; border-radius: 5px; font-weight: bold;">
            <i class="bi bi-file-pdf"></i> Download as PDF
        </button>
        <a href="participation_log.php" style="margin-left: 15px; text-decoration: none; color: #666; font-size: 0.9em;">← Back to Log</a>
    </div>

    <div class="header">
        <img src="ums_logo.png" alt="UMS Logo">
        <h2>UNIVERSITI MALAYSIA SABAH</h2>
        <p>OFFICIAL MERIT PARTICIPATION REPORT</p>
    </div>

    <div class="student-info">
        <p><strong>Full Name:</strong> <?= strtoupper($user['full_name']); ?></p>
        <p><strong>Matrix No:</strong> <?= $user['username']; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Activity</th>
                <th>Points Earned</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grand_total = 0;
            while($row = mysqli_fetch_assoc($result)): 
                $grand_total += $row['points'];
            ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($row['created_at'])); ?></td>
                <td><?= $row['event_name']; ?></td>
                <td><strong><?= $row['points']; ?></strong></td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($result) == 0): ?>
                <tr><td colspan="3" style="text-align:center; padding: 20px;">No approved participation records found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="total">Total Merit: <?= $grand_total; ?> pts</div>

    <div style="margin-top: 50px; font-size: 0.8em; color: #999; text-align: center;">
        <p>This is a computer-generated document. No signature is required.</p>
        <p>Generated on: <?= date('d/m/Y h:i A'); ?></p>
    </div>

</body>
</html>