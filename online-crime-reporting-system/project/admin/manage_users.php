<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['status'])) {
    $target_user_id = (int)$_POST['user_id'];
    $new_status = sanitize($_POST['status']);
    if (in_array($new_status, ['active', 'inactive', 'blocked'])) {
        $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ? AND role != 'admin'");
        $stmt->bind_param("si", $new_status, $target_user_id);
        if ($stmt->execute()) {
            recordAuditLog($conn, $_SESSION['user_id'], 'Update User Status', "User ID: $target_user_id -> $new_status");
            $success = 'User status updated!';
        } else {
            $error = 'Failed to update user status.';
        }
        $stmt->close();
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

$page_title = "Manage Users";
require_once '../includes/header.php';
?>

<div class="mb-4">
    <h2 class="mb-0">Manage Users</h2>
    <p class="text-muted">View and manage registered citizen accounts</p>
</div>

<?php if ($error) showAlert('error', $error); ?>
<?php if ($success) showAlert('success', $success); ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>PHONE</th>
                        <th>CITY</th>
                        <th>ROLE</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo htmlspecialchars($u['phone']); ?></td>
                            <td><?php echo htmlspecialchars($u['city']); ?></td>
                            <td><span class="badge bg-<?php echo ($u['role'] === 'admin') ? 'danger' : 'secondary'; ?>"><?php echo strtoupper($u['role']); ?></span></td>
                            <td>
                                <?php
                                $s_badge = ($u['status'] === 'active') ? 'success' : (($u['status'] === 'blocked') ? 'danger' : 'warning text-dark');
                                ?>
                                <span class="badge bg-<?php echo $s_badge; ?>"><?php echo strtoupper($u['status']); ?></span>
                            </td>
                            <td>
                                <?php if ($u['role'] !== 'admin'): ?>
                                    <form method="POST" class="d-flex gap-1">
                                        <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                        <select name="status" class="form-select form-select-sm" style="width: auto;">
                                            <option value="active" <?php echo ($u['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                            <option value="inactive" <?php echo ($u['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                            <option value="blocked" <?php echo ($u['status'] === 'blocked') ? 'selected' : ''; ?>>Blocked</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
