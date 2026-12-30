<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$complaint_id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT c.*, cc.category_name
    FROM complaints c
    LEFT JOIN crime_categories cc ON c.category_id = cc.id
    WHERE c.id = ? AND c.user_id = ?
");
$stmt->bind_param("ii", $complaint_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: ' . SITE_URL . 'user/my_complaints.php');
    exit;
}
$complaint = $result->fetch_assoc();
$stmt->close();

// Fetch timeline updates
$upd_stmt = $conn->prepare("
    SELECT cu.*, u.first_name, u.last_name, u.role
    FROM complaint_updates cu
    LEFT JOIN users u ON cu.updated_by = u.id
    WHERE cu.complaint_id = ?
    ORDER BY cu.created_at DESC
");
$upd_stmt->bind_param("i", $complaint_id);
$upd_stmt->execute();
$updates = $upd_stmt->get_result();

$page_title = "Complaint Details - " . $complaint['case_number'];
require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Complaint Details</h2>
        <p class="text-muted mb-0">Case Number: <strong><?php echo htmlspecialchars($complaint['case_number']); ?></strong></p>
    </div>
    <a href="<?php echo SITE_URL; ?>user/my_complaints.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to My Complaints
    </a>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><?php echo htmlspecialchars($complaint['title']); ?></h5>
                <span class="badge bg-light text-dark"><?php echo strtoupper(str_replace('_', ' ', $complaint['status'])); ?></span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-6">
                        <strong>Category:</strong> <?php echo htmlspecialchars($complaint['category_name'] ?? 'Other'); ?>
                    </div>
                    <div class="col-sm-6">
                        <strong>Priority:</strong>
                        <span class="badge bg-<?php echo getPriorityBadgeColor($complaint['priority']); ?>">
                            <?php echo strtoupper($complaint['priority']); ?>
                        </span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-6">
                        <strong>Incident Date:</strong> <?php echo formatDate($complaint['incident_date']); ?>
                    </div>
                    <div class="col-sm-6">
                        <strong>Incident Time:</strong> <?php echo htmlspecialchars($complaint['incident_time']); ?>
                    </div>
                </div>
                <div class="mb-3">
                    <strong>Location:</strong> <?php echo htmlspecialchars($complaint['location']); ?>
                    <?php if (!empty($complaint['latitude']) && !empty($complaint['longitude'])): ?>
                        <small class="text-muted">(<?php echo htmlspecialchars($complaint['latitude']); ?>, <?php echo htmlspecialchars($complaint['longitude']); ?>)</small>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <strong>Assigned Officer:</strong> <?php echo htmlspecialchars($complaint['assigned_officer'] ?: 'Unassigned'); ?>
                </div>
                <hr>
                <h6>Description</h6>
                <p class="mb-0"><?php echo nl2br(htmlspecialchars($complaint['description'])); ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Investigation Timeline</h5>
            </div>
            <div class="card-body">
                <?php if ($updates->num_rows > 0): ?>
                    <ul class="list-group list-group-flush">
                        <?php while ($upd = $updates->fetch_assoc()): ?>
                            <li class="list-group-item px-0">
                                <div class="small text-muted mb-1">
                                    <?php echo formatDateTime($upd['created_at']); ?> &bull;
                                    <strong><?php echo htmlspecialchars($upd['first_name'] . ' ' . $upd['last_name']); ?></strong>
                                </div>
                                <div><?php echo nl2br(htmlspecialchars($upd['update_text'])); ?></div>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0">No officer updates recorded yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
