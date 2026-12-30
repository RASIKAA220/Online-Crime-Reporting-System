<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$page_title = "Reports & Statistics";
require_once '../includes/header.php';

$total_complaints = $conn->query("SELECT COUNT(*) as total FROM complaints")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'")->fetch_assoc()['total'];
$resolved_count = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status = 'resolved'")->fetch_assoc()['total'];
$pending_count = $total_complaints - $resolved_count;

$resolved_pct = $total_complaints > 0 ? round(($resolved_count / $total_complaints) * 100) : 0;
$pending_pct = $total_complaints > 0 ? (100 - $resolved_pct) : 0;

$status_counts = [
    'filed' => 0,
    'under_review' => 0,
    'investigating' => 0,
    'resolved' => 0,
    'closed' => 0
];
$res = $conn->query("SELECT status, COUNT(*) as cnt FROM complaints GROUP BY status");
while ($row = $res->fetch_assoc()) {
    $status_counts[$row['status']] = (int)$row['cnt'];
}

$priority_counts = [];
$res_p = $conn->query("SELECT priority, COUNT(*) as cnt FROM complaints GROUP BY priority ORDER BY FIELD(priority, 'critical', 'high', 'medium', 'low')");
while ($row = $res_p->fetch_assoc()) {
    $priority_counts[$row['priority']] = (int)$row['cnt'];
}

$category_counts = [];
$res_c = $conn->query("
    SELECT cc.category_name, COUNT(c.id) as cnt
    FROM crime_categories cc
    LEFT JOIN complaints c ON cc.id = c.category_id
    GROUP BY cc.id
    ORDER BY cnt DESC
");
while ($row = $res_c->fetch_assoc()) {
    $category_counts[] = $row;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Reports &amp; Statistics</h2>
        <p class="text-muted mb-0">System overview and detailed analytics</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-dark">
        <i class="fas fa-print me-1"></i> Print Report
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-danger border-4">
            <div class="card-body text-center">
                <h6 class="text-muted">Total Complaints</h6>
                <h2 class="text-danger fw-bold mb-0"><?php echo $total_complaints; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-primary border-4">
            <div class="card-body text-center">
                <h6 class="text-muted">Total Users</h6>
                <h2 class="text-primary fw-bold mb-0"><?php echo $total_users; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-success border-4">
            <div class="card-body text-center">
                <h6 class="text-muted">Resolved</h6>
                <h2 class="text-success fw-bold mb-0"><?php echo $resolved_count; ?></h2>
                <small class="text-muted"><?php echo $resolved_pct; ?>%</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-warning border-4">
            <div class="card-body text-center">
                <h6 class="text-muted">Pending</h6>
                <h2 class="text-warning fw-bold mb-0"><?php echo $pending_count; ?></h2>
                <small class="text-muted"><?php echo $pending_pct; ?>%</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-light fw-bold">Complaints by Status</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr><td>Filed</td><td class="text-end fw-bold"><?php echo $status_counts['filed']; ?></td></tr>
                        <tr><td>Under Review</td><td class="text-end fw-bold"><?php echo $status_counts['under_review']; ?></td></tr>
                        <tr><td>Investigating</td><td class="text-end fw-bold"><?php echo $status_counts['investigating']; ?></td></tr>
                        <tr><td>Resolved</td><td class="text-end fw-bold"><?php echo $status_counts['resolved']; ?></td></tr>
                        <tr><td>Closed</td><td class="text-end fw-bold"><?php echo $status_counts['closed']; ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-light fw-bold">Complaints by Priority</div>
            <div class="card-body">
                <?php if (!empty($priority_counts)): ?>
                    <table class="table table-sm mb-0">
                        <tbody>
                            <?php foreach ($priority_counts as $prio => $cnt): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-<?php echo getPriorityBadgeColor($prio); ?>">
                                            <?php echo strtoupper($prio); ?>
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold"><?php echo $cnt; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted mb-0">No complaints recorded yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-light fw-bold">Complaints by Category</div>
            <div class="card-body">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th class="text-end">Total Complaints</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($category_counts as $cat): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
                                <td class="text-end fw-bold"><?php echo $cat['cnt']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
