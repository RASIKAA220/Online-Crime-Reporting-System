<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$page_title = "My Complaints";
require_once '../includes/header.php';

$user_id = $_SESSION['user_id'];
$status_filter = sanitize($_GET['status'] ?? 'all');

$sql = "
    SELECT c.*, cc.category_name
    FROM complaints c
    LEFT JOIN crime_categories cc ON c.category_id = cc.id
    WHERE c.user_id = ?
";
$params = [$user_id];
$types = "i";

if ($status_filter !== 'all' && in_array($status_filter, ['filed', 'under_review', 'investigating', 'resolved', 'closed'])) {
    $sql .= " AND c.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}
$sql .= " ORDER BY c.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$complaints = $stmt->get_result();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">My Complaints</h2>
        <p class="text-muted mb-0">Track all your filed complaints</p>
    </div>
    <a href="<?php echo SITE_URL; ?>user/file_complaint.php" class="btn btn-danger">
        <i class="fas fa-plus me-1"></i> FILE NEW COMPLAINT
    </a>
</div>

<div class="mb-3 d-flex flex-wrap gap-2">
    <?php
    $tabs = [
        'all' => 'ALL',
        'filed' => 'FILED',
        'under_review' => 'UNDER REVIEW',
        'investigating' => 'INVESTIGATING',
        'resolved' => 'RESOLVED',
        'closed' => 'CLOSED'
    ];
    foreach ($tabs as $key => $label):
        $active = ($status_filter === $key) ? 'btn-dark' : 'btn-outline-secondary';
    ?>
        <a href="?status=<?php echo $key; ?>" class="btn btn-sm <?php echo $active; ?>"><?php echo $label; ?></a>
    <?php endforeach; ?>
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
                            <th>TITLE</th>
                            <th>PRIORITY</th>
                            <th>STATUS</th>
                            <th>FILED DATE</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($c = $complaints->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($c['case_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($c['category_name'] ?? 'Other'); ?></td>
                                <td><?php echo htmlspecialchars(substr($c['title'], 0, 35)) . (strlen($c['title']) > 35 ? '...' : ''); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo getPriorityBadgeColor($c['priority']); ?>">
                                        <?php echo strtoupper($c['priority']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo getStatusBadgeColor($c['status']); ?>">
                                        <?php echo strtoupper(str_replace('_', ' ', $c['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($c['created_at']); ?></td>
                                <td>
                                    <a href="<?php echo SITE_URL; ?>user/complaint_details.php?id=<?php echo $c['id']; ?>" class="btn btn-sm btn-info text-white">VIEW</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info mb-0">
                No complaints found for this filter. <a href="<?php echo SITE_URL; ?>user/file_complaint.php">File a new complaint</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
