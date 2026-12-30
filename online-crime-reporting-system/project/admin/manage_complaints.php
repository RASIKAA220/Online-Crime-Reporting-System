<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$page_title = "Manage Complaints";
require_once '../includes/header.php';

$status_filter = sanitize($_GET['status'] ?? '');
$priority_filter = sanitize($_GET['priority'] ?? '');

$sql = "
    SELECT c.*, cc.category_name, CONCAT(u.first_name, ' ', u.last_name) AS filed_by
    FROM complaints c
    LEFT JOIN crime_categories cc ON c.category_id = cc.id
    LEFT JOIN users u ON c.user_id = u.id
    WHERE 1=1
";
$params = [];
$types = "";

if (!empty($status_filter)) {
    $sql .= " AND c.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}
if (!empty($priority_filter)) {
    $sql .= " AND c.priority = ?";
    $params[] = $priority_filter;
    $types .= "s";
}
$sql .= " ORDER BY c.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$complaints = $stmt->get_result();
?>

<div class="mb-4">
    <h2 class="mb-0">Manage Complaints</h2>
    <p class="text-muted">Review, track, and manage all complaints</p>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="filed" <?php echo ($status_filter === 'filed') ? 'selected' : ''; ?>>Filed</option>
                    <option value="under_review" <?php echo ($status_filter === 'under_review') ? 'selected' : ''; ?>>Under Review</option>
                    <option value="investigating" <?php echo ($status_filter === 'investigating') ? 'selected' : ''; ?>>Investigating</option>
                    <option value="resolved" <?php echo ($status_filter === 'resolved') ? 'selected' : ''; ?>>Resolved</option>
                    <option value="closed" <?php echo ($status_filter === 'closed') ? 'selected' : ''; ?>>Closed</option>
                </select>
            </div>
            <div class="col-md-5">
                <select name="priority" class="form-select">
                    <option value="">All Priority</option>
                    <option value="low" <?php echo ($priority_filter === 'low') ? 'selected' : ''; ?>>Low</option>
                    <option value="medium" <?php echo ($priority_filter === 'medium') ? 'selected' : ''; ?>>Medium</option>
                    <option value="high" <?php echo ($priority_filter === 'high') ? 'selected' : ''; ?>>High</option>
                    <option value="critical" <?php echo ($priority_filter === 'critical') ? 'selected' : ''; ?>>Critical</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-danger w-100">FILTER</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if ($complaints->num_rows > 0): ?>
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
                            <th>OFFICER</th>
                            <th>DATE</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($c = $complaints->fetch_assoc()): ?>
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
                                <td><?php echo htmlspecialchars($c['assigned_officer'] ?: 'Unassigned'); ?></td>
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
            <div class="alert alert-info mb-0">No complaints match your filter criteria.</div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
