<?php
// We don't need to include db_conn.php here because this file 
// is "included" into index.php which already has the connection.

$leader_q = "SELECT 
                CASE 
                    WHEN username LIKE 'FS%' THEN 'Asasi Sains'
                    WHEN username LIKE 'FT%' THEN 'Asasi IT'
                    WHEN username LIKE 'FA%' THEN 'Agrisains'
                    WHEN username LIKE 'FX%' THEN 'Sains Sosial'
                    ELSE 'Other'
                END as program,
                SUM(events.points) as total_merit
             FROM registrations 
             JOIN users ON registrations.user_id = users.id 
             JOIN events ON registrations.event_id = events.id 
             WHERE registrations.status = 'Approved'
             GROUP BY program
             ORDER BY total_merit DESC";

$leader_res = mysqli_query($conn, $leader_q);
?>

<div class="card border-0 shadow-sm p-4">
    <h5 class="fw-bold mb-3">🏆 PPST Program Leaderboard</h5>
    <table class="table align-middle table-hover">
        <thead class="text-muted small">
            <tr>
                <th>Program Name</th>
                <th class="text-end">Total Approved Points</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($leader_res) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($leader_res)): ?>
                <tr>
                    <td>
                        <span class="fw-bold"><?= $row['program']; ?></span>
                    </td>
                    <td class="text-end">
                        <span class="badge bg-success px-3 py-2"><?= number_format($row['total_merit']); ?> pts</span>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2" class="text-center py-3 text-muted">No approved points yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>