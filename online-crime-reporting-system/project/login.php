<?php
ob_start();
require_once 'config/config.php';
require_once 'includes/functions.php';

// Check if already logged in BEFORE any output
if (isLoggedIn()) {
    ob_clean();
    if (isAdmin()) {
        header('Location: ' . SITE_URL . 'admin/dashboard.php');
    } else {
        header('Location: ' . SITE_URL . 'user/dashboard.php');
    }
    exit;
}

$error = '';
$success = '';

// Check if coming from registration
if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $success = 'Registration successful! Please login with your credentials.';
}

// Handle login POST BEFORE any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required!';
    } else {
        $stmt = $conn->prepare("SELECT id, password, first_name, last_name, role, status FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ($user['status'] === 'blocked') {
                $error = 'Your account has been blocked. Contact administrator.';
            } elseif ($user['status'] === 'inactive') {
                $error = 'Your account is inactive. Contact administrator.';
            } elseif (verifyPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $email;
                $_SESSION['name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['role'] = $user['role'];

                recordAuditLog($conn, $user['id'], 'User Login', "Email: $email");

                if ($user['role'] === 'admin') {
                    ob_clean();
                    header('Location: ' . SITE_URL . 'admin/dashboard.php');
                    exit;
                } else {
                    ob_clean();
                    header('Location: ' . SITE_URL . 'user/dashboard.php');
                    exit;
                }
            } else {
                $error = 'Invalid email or password!';
            }
        } else {
            $error = 'Invalid email or password!';
        }
        $stmt->close();
    }
}

$page_title = "Login";
require_once 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">User Login</h4>
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <?php showAlert('success', $success); ?>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <?php showAlert('error', $error); ?>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Login</button>
                    </form>

                    <div class="text-center mt-3">
                        <p>Don't have an account? <a href="<?php echo SITE_URL; ?>register.php">Register here</a></p>
                    </div>
                    <hr>
                    <div class="alert alert-info mb-0" role="alert">
                        <strong>Demo Admin:</strong><br>
                        Email: admin@crime.com<br>
                        Password: admin123
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
<?php ob_end_flush(); ?>
