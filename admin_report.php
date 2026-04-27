<?php
// 1. Initialize session
session_start();

/** * SECURITY: PREVENT BROWSER CACHING 
 * These headers prevent the back-button from showing the report 
 * after the admin has logged out.
 */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include "db_conn.php";

// Role-Based Access Control
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$filter_event = $_GET['event_filter'] ?? '';
$search_query = $_GET['search_query'] ?? '';

// 1. STATS: Total Students
$total_students_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='student'");
$total_students = mysqli_fetch_assoc($total_students_query)['total'];

// 2. GRAPH 1: Monthly Trend (Integers only)
$trend_query = mysqli_query($conn, "SELECT MONTHNAME(r.date_joined) as m_name, COUNT(DISTINCT r.user_id) as total 
    FROM registrations r INNER JOIN users u ON r.user_id = u.id
    WHERE r.status = 'Approved' GROUP BY MONTH(r.date_joined) ORDER BY MONTH(r.date_joined) ASC");
$months = []; $totals = [];
while($row = mysqli_fetch_assoc($trend_query)) { $months[] = $row['m_name']; $totals[] = $row['total']; }

// 3. GRAPH 2: Sport Popularity
$pop_query = mysqli_query($conn, "SELECT e.event_name, COUNT(r.id) as total 
    FROM events e LEFT JOIN registrations r ON e.id = r.event_id 
    GROUP BY e.id ORDER BY total DESC");
$pop_labels = []; $pop_data = [];
while($row = mysqli_fetch_assoc($pop_query)) { $pop_labels[] = $row['event_name']; $pop_data[] = $row['total']; }

// 4. GRAPH 3: Repetition Score
$success_rate = 0; $selected_event_name = ""; 
if (!empty($filter_event)) {
    $name_res = mysqli_query($conn, "SELECT event_name FROM events WHERE id = '$filter_event'");
    $selected_event_name = mysqli_fetch_assoc($name_res)['event_name'] ?? "";
    $check_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM registrations WHERE event_id = '$filter_event'");
    $count = mysqli_fetch_assoc($check_res)['count'];
    $success_rate = ($count / 635) * 100; 
}

// 5. DATA TABLE: Filtered Search Logic
$table_sql = "SELECT u.full_name, u.username, e.event_name, r.status, r.date_joined 
              FROM registrations r JOIN users u ON r.user_id = u.id JOIN events e ON r.event_id = e.id WHERE 1=1";
if (!empty($filter_event)) { $table_sql .= " AND e.id = '$filter_event'"; }
if (!empty($search_query)) {
    $search = mysqli_real_escape_string($conn, $search_query);
    $table_sql .= " AND (u.full_name LIKE '%$search%' OR u.username LIKE '%$search%')";
}
$table_sql .= " ORDER BY r.date_joined DESC";
$table_result = mysqli_query($conn, $table_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sports Intelligence Report - PPST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar-spacer { width: 280px; }
        .report-card { border: none; border-radius: 15px; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .logo-png { height: 80px; width: auto; object-fit: contain; }

        @media print {
            body { display: block !important; background: white !important; }
            .sidebar-spacer, .d-print-none, .btn, .filter-section { display: none !important; }
            .main-content { margin: 0 !important; width: 100% !important; padding: 0 !important; }
            .row { display: block !important; }
            .col-md-12, .col-md-7, .col-md-5 { width: 100% !important; margin-bottom: 20px; }
            .report-card { break-inside: avoid; border: 1px solid #eee !important; box-shadow: none !important; }
            * { -webkit-print-color-adjust: exact !important; }
        }
    </style>
</head>
<body class="bg-light"> 
    <div class="d-flex"> 
        <div class="sidebar-spacer d-print-none"><?php include "sidebar.php"; ?></div>
        
        <div class="p-5 main-content" style="flex: 1;">
            
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom text-dark">
                <div class="d-flex align-items-center">
                    <img src="ums_logo.png" alt="UMS" class="logo-png me-3">
                    <div>
                        <h2 class="fw-bold mb-0">Sports Intelligence Report</h2>
                        <p class="text-muted small mb-0">Preparatory Centre for Science and Technology (PPST)</p>
                    </div>
                </div>
            </div>

            <div class="report-card p-4 mb-4 d-print-none border border-primary shadow-sm">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-gear-wide-connected me-2"></i>PDF Report Customization</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="cPop" checked onchange="toggleSection('secPop', this.checked)">
                            <label class="form-check-label small fw-bold text-dark" for="cPop">Sport Popularity</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="cScore" checked onchange="toggleSection('secScore', this.checked)">
                            <label class="form-check-label small fw-bold text-dark" for="cScore">Repetition Score</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="cTrend" checked onchange="toggleSection('secTrend', this.checked)">
                            <label class="form-check-label small fw-bold text-dark" for="cTrend">Monthly Trend</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="cTable" checked onchange="toggleSection('secTable', this.checked)">
                            <label class="form-check-label small fw-bold text-dark" for="cTable">Include Student Table</label>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button onclick="window.print()" class="btn btn-dark fw-bold shadow-sm"><i class="bi bi-file-pdf me-2"></i>Download Selected Sections</button>
                </div>
            </div>

            <div class="report-card p-4 mb-4 d-print-none filter-section shadow-sm">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="fw-bold small mb-1 text-muted text-uppercase">Search Student</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-primary"><i class="bi bi-search text-primary"></i></span>
                            <input type="text" name="search_query" class="form-control border-primary" placeholder="Name or Matrix No" value="<?= htmlspecialchars($search_query); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold small mb-1 text-muted text-uppercase">Activity Filter</label>
                        <select name="event_filter" class="form-select border-primary">
                            <option value=""> All Activities </option>
                            <?php $ev_list = mysqli_query($conn, "SELECT id, event_name FROM events");
                            while($ev = mysqli_fetch_assoc($ev_list)) {
                                $selected = ($filter_event == $ev['id']) ? 'selected' : '';
                                echo "<option value='{$ev['id']}' $selected>{$ev['event_name']}</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Apply Filters</button>
                        <a href="admin_report.php" class="btn btn-outline-secondary px-3 shadow-sm">Reset</a>
                    </div>
                </form>
            </div>

            <div class="row g-4">
                
                <div class="col-md-7" id="secPop">
                    <div class="report-card p-4 h-100">
                        <h5 class="fw-bold text-dark mb-1"><i class="bi bi-bar-chart-line text-success me-2"></i>Sport Popularity</h5>
                        <p class="text-muted small mb-4">Total registrations per activity</p>
                        <div style="height: 300px;"><canvas id="popularityChart"></canvas></div>
                    </div>
                </div>

                <div class="col-md-5" id="secScore">
                    <div class="report-card p-4 h-100 text-center">
                        <h5 class="fw-bold text-dark mb-1">Repetition Score: <?= !empty($selected_event_name) ? strtoupper($selected_event_name) : "Overall"; ?></h5>
                        <p class="text-muted small mb-4">Cohort Reach (Benchmark: 635 Students)</p>
                        <?php if(!empty($filter_event)): ?>
                            <div class="position-relative" style="height: 200px;">
                                <canvas id="repetitionChart"></canvas>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <h3 class="fw-bold mb-0"><?= number_format($success_rate, 1); ?>%</h3>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="py-5 text-muted"><p><i class="bi bi-funnel me-2"></i>Filter by sport to see score.</p></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-12" id="secTrend">
                    <div class="report-card p-4">
                        <h5 class="fw-bold text-dark mb-1">Monthly Participation Trend</h5>
                        <p class="text-muted small mb-3">Overall unique student headcount verified per month.</p>
                        <div style="height: 250px;"><canvas id="participationChart"></canvas></div>
                    </div>
                </div>

                <div class="col-md-12" id="secTable">
                    <div class="report-card overflow-hidden shadow-sm">
                        <div class="p-3 bg-dark text-white fw-bold small"><i class="bi bi-table me-2"></i>Detailed Participation Log</div>
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Student Name</th><th>Matrix No</th><th>Activity</th><th>Status</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($table_result) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($table_result)): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold small text-dark"><?= strtoupper($row['full_name']); ?></td>
                                            <td class="small text-dark"><?= $row['username']; ?></td>
                                            <td class="small text-dark"><?= $row['event_name']; ?></td>
                                            <td>
                                                <span class="badge <?= ($row['status'] === 'Approved') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                                    <?= ($row['status'] === 'Approved') ? 'Verified' : 'RSVP\'d'; ?>
                                                </span>
                                            </td>
                                            <td class="text-muted small"><?= date('d/m/Y', strtotime($row['date_joined'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center py-4 text-muted">No records found matching search.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-none d-print-block mt-5 text-center text-muted small">
                <hr><p>Generated on: <?= date('d/m/Y h:i A'); ?> | PPST Sports Portal Intelligence</p>
            </div>
        </div>
    </div>

    <script>
    function toggleSection(sid, show) {
        const el = document.getElementById(sid);
        if(show) {
            el.classList.remove('d-print-none', 'd-none');
        } else {
            el.classList.add('d-print-none', 'd-none');
        }
    }

    // 1. Monthly Participation Chart (Whole Numbers Only)
    new Chart(document.getElementById('participationChart'), {
        type: 'bar',
        data: { labels: <?= json_encode($months); ?>, datasets: [{ label: 'Students', data: <?= json_encode($totals); ?>, backgroundColor: '#0d6efd' }] },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0, stepSize: 1 } } }
        }
    });

    // 2. Sport Popularity Chart (Whole Numbers Only)
    new Chart(document.getElementById('popularityChart'), {
        type: 'bar',
        data: { labels: <?= json_encode($pop_labels); ?>, datasets: [{ label: 'Total', data: <?= json_encode($pop_data); ?>, backgroundColor: '#198754' }] },
        options: { 
            indexAxis: 'y', 
            responsive: true, 
            maintainAspectRatio: false,
            scales: { x: { beginAtZero: true, ticks: { precision: 0, stepSize: 1 } } }
        }
    });

    <?php if(!empty($filter_event)): ?>
    new Chart(document.getElementById('repetitionChart'), {
        type: 'doughnut',
        data: { labels: ['Joined', 'Remaining'], datasets: [{ data: [<?= $success_rate; ?>, <?= 100 - $success_rate; ?>], backgroundColor: ['#0d6efd', '#f8f9fa'], borderWidth: 0 }] },
        options: { cutout: '80%', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });
    <?php endif; ?>
    </script>
</body>
</html>