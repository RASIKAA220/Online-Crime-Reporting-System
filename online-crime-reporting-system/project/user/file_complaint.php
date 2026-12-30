<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ' . SITE_URL . 'login.php');
    exit;
}

$page_title = "File Complaint";
require_once '../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)($_POST['category_id'] ?? 0);
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $incident_date = sanitize($_POST['incident_date'] ?? '');
    $incident_time = sanitize($_POST['incident_time'] ?? '');
    $location = sanitize($_POST['location'] ?? '');
    $latitude = sanitize($_POST['latitude'] ?? '');
    $longitude = sanitize($_POST['longitude'] ?? '');
    $priority = sanitize($_POST['priority'] ?? 'medium');

    if (empty($category_id) || empty($title) || empty($description) || empty($incident_date) || empty($incident_time) || empty($location)) {
        $error = 'All required fields must be filled!';
    } else {
        $case_number = generateCaseNumber();
        $user_id = $_SESSION['user_id'];
        $status = 'filed';

        $stmt = $conn->prepare("
            INSERT INTO complaints (user_id, category_id, title, description, incident_date, incident_time, location, latitude, longitude, status, priority, case_number)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "iissssssssss",
            $user_id, $category_id, $title, $description, $incident_date, $incident_time,
            $location, $latitude, $longitude, $status, $priority, $case_number
        );

        if ($stmt->execute()) {
            $complaint_id = $stmt->insert_id;
            recordAuditLog($conn, $user_id, 'File Complaint', "Case: $case_number");
            $success = "Complaint filed successfully! Your Case Number: <strong>$case_number</strong>";
            $_POST = [];
        } else {
            $error = 'Error filing complaint. Please try again.';
        }
        $stmt->close();
    }
}

// Get crime categories
$categories_result = $conn->query("SELECT * FROM crime_categories ORDER BY category_name");
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>File a Crime Complaint</h2>
        <p class="text-muted">Provide detailed information about the crime incident</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Complaint Form</h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <?php showAlert('error', $error); ?>
                <?php endif; ?>
                <?php if ($success): ?>
                    <?php showAlert('success', $success); ?>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Crime Category <span class="text-danger">*</span></label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Select a category</option>
                            <?php while ($category = $categories_result->fetch_assoc()): ?>
                                <option value="<?php echo $category['id']; ?>"
                                    <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['category_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Complaint Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title"
                            value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Detailed Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="5" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="incident_date" class="form-label">Date of Incident <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="incident_date" name="incident_date"
                                    value="<?php echo htmlspecialchars($_POST['incident_date'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="incident_time" class="form-label">Time of Incident <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="incident_time" name="incident_time"
                                    value="<?php echo htmlspecialchars($_POST['incident_time'] ?? ''); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location/Place of Incident <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="location" name="location"
                            value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="latitude" class="form-label">Latitude (Optional)</label>
                                <input type="number" class="form-control" id="latitude" name="latitude"
                                    value="<?php echo htmlspecialchars($_POST['latitude'] ?? ''); ?>" step="0.00000001">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="longitude" class="form-label">Longitude (Optional)</label>
                                <input type="number" class="form-control" id="longitude" name="longitude"
                                    value="<?php echo htmlspecialchars($_POST['longitude'] ?? ''); ?>" step="0.00000001">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="priority" class="form-label">Priority Level</label>
                        <select class="form-select" id="priority" name="priority">
                            <option value="low" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'low') ? 'selected' : ''; ?>>Low</option>
                            <option value="medium" <?php echo (!isset($_POST['priority']) || $_POST['priority'] == 'medium') ? 'selected' : ''; ?>>Medium</option>
                            <option value="high" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'high') ? 'selected' : ''; ?>>High</option>
                            <option value="critical" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'critical') ? 'selected' : ''; ?>>Critical</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-paper-plane me-1"></i> File Complaint
                    </button>
                    <a href="<?php echo SITE_URL; ?>user/dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Important Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Before Filing:</strong></p>
                <ul>
                    <li>Provide accurate information</li>
                    <li>Include as much detail as possible</li>
                    <li>Specify exact date and time if possible</li>
                    <li>Include location coordinates if available</li>
                </ul>
                <p><strong>After Filing:</strong></p>
                <ul>
                    <li>You'll receive a Case Number</li>
                    <li>Track your complaint status</li>
                    <li>Receive updates from officers</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
