<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$complaint_id = (int)($_GET['id'] ?? 0);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_status = sanitize($_POST['status'] ?? '');
    $assigned_officer = sanitize($_POST['assigned_officer'] ?? 'Unassigned');
    $update_text = sanitize($_POST['update_text'] ?? '');

    $stmt = $conn->prepare("UPDATE complaints SET status = ?, assigned_officer = ? WHERE id = ?");
    $stmt->bind_param("ssi", $new_status, $assigned_officer, $complaint_id);

    if ($stmt->execute()) {
        if (!empty($update_text)) {
            $upd = $conn->prepare("INSERT INTO complaint_updates (complaint_id, update_text, updated_by) VALUES (?, ?, ?)");
            $upd->bind_param("isi", $complaint_id, $update_text, $_SESSION['user_id']);
            $upd->execute();
            $upd->close();
        }
        recordAuditLog($conn, $_SESSION['user_id'], 'Update Complaint', "Complaint ID: $complaint_id, Status: $new_status, Officer: $assigned_officer");
        $success = 'Complaint updated successfully!';
    } else {
        $error = 'Failed to update complaint.';
    }
    $stmt->close();
}

$stmt = $conn->prepare("
    SELECT c.*, cc.category_name, CONCAT(u.first_name, ' ', u.last_name) AS filed_by, u.email AS user_email, u.phone AS user_phone
    FROM complaints c
    LEFT JOIN crime_categories cc ON c.category_id = cc.id
    LEFT JOIN users u ON c.user_id = u.id
    WHERE c.id = ?
");
$stmt->bind_param("i", $complaint_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: ' . SITE_URL . 'admin/manage_complaints.php');
    exit;
}
$complaint = $result->fetch_assoc();
$stmt->close();

$upd_stmt = $conn->prepare("
    SELECT cu.*, u.first_name, u.last_name
    FROM complaint_updates cu
    LEFT JOIN users u ON cu.updated_by = u.id
    WHERE cu.complaint_id = ?
    ORDER BY cu.created_at DESC
");
$upd_stmt->bind_param("i", $complaint_id);
$upd_stmt->execute();
$updates = $upd_stmt->get_result();

$page_title = "Manage Complaint - " . $complaint['case_number'];
require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Manage Complaint</h2>
        <p class="text-muted mb-0">Case Number: <strong><?php echo htmlspecialchars($complaint['case_number']); ?></strong></p>
    </div>
    <a href="<?php echo SITE_URL; ?>admin/manage_complaints.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Manage Complaints
    </a>
</div>

<?php if ($error) showAlert('error', $error); ?>
<?php if ($success) showAlert('success', $success); ?>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><?php echo htmlspecialchars($complaint['title']); ?></h5>
                <span class="badge bg-light text-dark"><?php echo strtoupper(str_replace('_', ' ', $complaint['status'])); ?></span>
            </div>
            <div class="card-body">
                <p><strong>Filed By:</strong> <?php echo htmlspecialchars($complaint['filed_by']); ?> (<?php echo htmlspecialchars($complaint['user_email']); ?>, <?php echo htmlspecialchars($complaint['user_phone']); ?>)</p>
                <p><strong>Category:</strong> <?php echo htmlspecialchars($complaint['category_name'] ?? 'Other'); ?> | <strong>Priority:</strong> <?php echo strtoupper($complaint['priority']); ?></p>
                <p><strong>Incident Date &amp; Time:</strong> <?php echo formatDate($complaint['incident_date']); ?> at <?php echo htmlspecialchars($complaint['incident_time']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($complaint['location']); ?></p>
                <hr>
                <h6>Description</h6>
                <p class="mb-0"><?php echo nl2br(htmlspecialchars($complaint['description'])); ?></p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Progress Timeline</h5>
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
                    <p class="text-muted mb-0">No progress updates yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Update Status &amp; Assign Officer</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <?php
                            $statuses = ['filed' => 'Filed', 'under_review' => 'Under Review', 'investigating' => 'Investigating', 'resolved' => 'Resolved', 'closed' => 'Closed'];
                            foreach ($statuses as $val => $lbl):
                            ?>
                                <option value="<?php echo $val; ?>" <?php echo ($complaint['status'] === $val) ? 'selected' : ''; ?>><?php echo $lbl; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assigned Officer</label>
                        <input type="text" name="assigned_officer" class="form-control" value="<?php echo htmlspecialchars($complaint['assigned_officer'] ?? 'Unassigned'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Add Progress Update</label>
                        <textarea name="update_text" class="form-control" rows="4" placeholder="Enter investigation notes or status update..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
