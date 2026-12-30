<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$page_title = "My Dashboard";
require_once '../includes/header.php';

$user_id = $_SESSION['user_id'];

// Get user's statistics
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM complaints WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_complaints = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM complaints WHERE user_id = ? AND status = 'filed'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$filed_complaints = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM complaints WHERE user_id = ? AND status = 'resolved'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$resolved_complaints = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM complaints WHERE user_id = ? AND status = 'investigating'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$investigating_complaints = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// Get recent complaints
$stmt = $conn->prepare("
    SELECT c.*, cc.category_name
    FROM complaints c
    LEFT JOIN crime_categories cc ON c.category_id = cc.id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
    LIMIT 10
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_complaints = $stmt->get_result();
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
        <p class="text-muted">Your Crime Complaint Dashboard</p>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card border-danger shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Total Complaints</h5>
                <h2 class="text-danger"><?php echo $total_complaints; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Filed</h5>
                <h2 class="text-info"><?php echo $filed_complaints; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Investigating</h5>
                <h2 class="text-warning"><?php echo $investigating_complaints; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success shadow-sm">
            <div class="card-body text-center">
                <h5 class="card-title">Resolved</h5>
                <h2 class="text-success"><?php echo $resolved_complaints; ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12 d-flex gap-2">
        <a href="<?php echo SITE_URL; ?>user/file_complaint.php" class="btn btn-danger">
            <i class="fas fa-plus"></i> File New Complaint
        </a>
        <a href="<?php echo SITE_URL; ?>user/my_complaints.php" class="btn btn-outline-danger">
            <i class="fas fa-list"></i> View All Complaints
        </a>
        <a href="<?php echo SITE_URL; ?>user/profile.php" class="btn btn-outline-secondary">
            <i class="fas fa-user-cog"></i> Profile Settings
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Recent Complaints</h5>
            </div>
            <div class="card-body">
                <?php if ($recent_complaints->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Case #</th>
                                    <th>Category</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Filed Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($complaint = $recent_complaints->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($complaint['case_number']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($complaint['category_name'] ?? 'Other'); ?></td>
                                        <td><?php echo htmlspecialchars(substr($complaint['title'], 0, 30)) . (strlen($complaint['title']) > 30 ? '...' : ''); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo getStatusBadgeColor($complaint['status']); ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatDate($complaint['created_at']); ?></td>
                                        <td>
                                            <a href="<?php echo SITE_URL; ?>user/complaint_details.php?id=<?php echo $complaint['id']; ?>" class="btn btn-sm btn-info text-white">View</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info mb-0">
                        No complaints filed yet. <a href="<?php echo SITE_URL; ?>user/file_complaint.php">File your first complaint</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
