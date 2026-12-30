<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$page_title = "Admin Dashboard";
require_once '../includes/header.php';

$total_complaints = $conn->query("SELECT COUNT(*) as total FROM complaints")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'")->fetch_assoc()['total'];
$under_review = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status = 'under_review'")->fetch_assoc()['total'];
$resolved = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status = 'resolved'")->fetch_assoc()['total'];
$filed = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status = 'filed'")->fetch_assoc()['total'];
$investigating = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status = 'investigating'")->fetch_assoc()['total'];

$recent_complaints = $conn->query("
    SELECT c.*, cc.category_name, CONCAT(u.first_name, ' ', u.last_name) AS filed_by
    FROM complaints c
    LEFT JOIN crime_categories cc ON c.category_id = cc.id
    LEFT JOIN users u ON c.user_id = u.id
    ORDER BY c.created_at DESC
    LIMIT 10
");
?>

<div class="mb-4">
    <h2 class="mb-0">Admin Dashboard</h2>
    <p class="text-muted">System Statistics and Management</p>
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
        <div class="card shadow-sm border-start border-warning border-4">
            <div class="card-body text-center">
                <h6 class="text-muted">Under Review</h6>
                <h2 class="text-warning fw-bold mb-0"><?php echo $under_review; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-start border-success border-4">
            <div class="card-body text-center">
                <h6 class="text-muted">Resolved</h6>
                <h2 class="text-success fw-bold mb-0"><?php echo $resolved; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6 class="text-muted">Filed</h6>
                <h2 class="fw-bold mb-0"><?php echo $filed; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6 class="text-muted">Investigating</h6>
                <h2 class="fw-bold mb-0"><?php echo $investigating; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6 d-flex align-items-center gap-2 flex-wrap">
        <a href="<?php echo SITE_URL; ?>admin/manage_complaints.php" class="btn btn-danger fw-bold">MANAGE COMPLAINTS</a>
        <a href="<?php echo SITE_URL; ?>admin/manage_users.php" class="btn btn-info text-white fw-bold">MANAGE USERS</a>
        <a href="<?php echo SITE_URL; ?>admin/reports.php" class="btn btn-success fw-bold">VIEW REPORTS</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Recent Complaints</h5>
    </div>
    <div class="card-body">
        <?php if ($recent_complaints->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>CASE #</th>
                            <th>CATEGORY</th>
                            <th>FILED BY</th>
                            <th>TITLE</th>
                            <th>STATUS</th>
                            <th>PRIORITY</th>
                            <th>DATE</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($c = $recent_complaints->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($c['case_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($c['category_name'] ?? 'Other'); ?></td>
                                <td><?php echo htmlspecialchars($c['filed_by']); ?></td>
                                <td><?php echo htmlspecialchars(substr($c['title'], 0, 28)) . (strlen($c['title']) > 28 ? '...' : ''); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo getStatusBadgeColor($c['status']); ?>">
                                        <?php echo strtoupper(str_replace('_', ' ', $c['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo getPriorityBadgeColor($c['priority']); ?>">
                                        <?php echo strtoupper($c['priority']); ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($c['created_at']); ?></td>
                                <td>
                                    <a href="<?php echo SITE_URL; ?>admin/complaint_details.php?id=<?php echo $c['id']; ?>" class="btn btn-sm btn-info text-white">VIEW</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0">No complaints found.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
