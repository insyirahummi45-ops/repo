<?php
session_start();
include "db_conn.php";

// 1. SECURITY: Ensure the user is logged in to see the rankings
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 2. SQL QUERY: Calculate total approved points for each student
// This joins Users, Registrations, and Events to sum the merit points
$query = "SELECT users.full_name, users.username, SUM(events.points) as total_points 
          FROM registrations 
          JOIN users ON registrations.user_id = users.id 
          JOIN events ON registrations.event_id = events.id 
          WHERE registrations.status = 'Approved' 
          GROUP BY users.id 
          ORDER BY total_points DESC 
          LIMIT 10"; // Only show top 10 for a competitive leaderboard
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Leaderboard - PPST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .leaderboard-card { border: none; border-radius: 15px; }
        .top-rank { font-size: 1.2rem; font-weight: bold; }
        .gold { color: #FFD700; }
        .silver { color: #C0C0C0; }
        .bronze { color: #CD7F32; }
    </style>
</head>
<body class="d-flex bg-light">

    <?php include "sidebar.php"; ?>

    <div class="p-5" style="margin-left: 280px; width: 100%;">
        <div class="mb-4 text-center">
            <h1 class="fw-bold">🏆 Sports Merit Leaderboard</h1>
            <p class="text-muted">Top student participants at University Malaysia Sabah (PPST)</p>
        </div>

        <div class="card leaderboard-card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width: 100px;">Rank</th>
                            <th>Student Name</th>
                            <th>Matrix Number</th>
                            <th class="text-center">Total Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $rank = 1;
                        if(mysqli_num_rows($result) > 0):
                            while($row = mysqli_fetch_assoc($result)): 
                                // Highlighting top 3
                                $medal = "";
                                if($rank == 1) $medal = "<span class='top-rank gold'>🥇</span>";
                                elseif($rank == 2) $medal = "<span class='top-rank silver'>🥈</span>";
                                elseif($rank == 3) $medal = "<span class='top-rank bronze'>🥉</span>";
                                else $medal = $rank;
                        ?>
                        <tr>
                            <td class="text-center fw-bold"><?= $medal; ?></td>
                            <td class="fw-bold text-uppercase"><?= $row['full_name']; ?></td>
                            <td><code><?= $row['username']; ?></code></td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    <?= $row['total_points']; ?> Merit Points
                                </span>
                            </td>
                        </tr>
                        <?php 
                            $rank++;
                            endwhile; 
                        else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    No participation data available yet. Be the first to join!
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 text-center">
            <p class="small text-muted">
                * Leaderboard data is updated automatically once participation is approved by the Admin.
            </p>
        </div>
    </div>

</body>
</html>