<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

// Google OAuth configuration
$google_client_id = '484770203663-0tlr21715m74ugilpcu5ul5pdv6mr49r.apps.googleusercontent.com'; // <<<< CLIENT ID
$google_redirect_uri = 'http://localhost/ecommerce/google_callback.php';
$state = bin2hex(random_bytes(16));
$_SESSION['google_state'] = $state;

$google_auth_url = 'https://accounts.google.com/o/oauth2/auth?' . http_build_query([
    'client_id' => $google_client_id,
    'redirect_uri' => $google_redirect_uri,
    'response_type' => 'code',
    'scope' => 'email profile',
    'access_type' => 'online',
    'prompt' => 'select_account',
    'state' => $state
]);

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = "Email and password are required.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, name, password FROM users WHERE email = ? LIMIT 1");
        if (!$stmt) {
            $error = "Database error. Please try again.";
        } else {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = $result ? mysqli_fetch_assoc($result) : null;
            mysqli_stmt_close($stmt);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['user_name'] = $user['name'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid email or password!";
            }
        }
    }
}

include "header.php";
?>

<div class="container mt-5" style="max-width: 480px;" data-aos="zoom-in">
    <div class="card p-4">
        <div class="text-center mb-4">
            <div style="font-size: 3rem;"></div>
            <h3 class="fw-bold">Welcome Back</h3>
            <p class="opacity-75">Login to your account</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="on">
            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" required 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                       placeholder="you@example.com">
            </div>

            <!-- Password with show/hide toggle -->
            <div class="mb-3">
                <label class="form-label">Password:</label>
                <div class="position-relative">
                    <input type="password" name="password" id="loginPasswordInput" class="form-control" required 
                           placeholder="••••••••">
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" 
                          style="cursor: pointer; z-index: 10;" 
                          onclick="toggleLoginPassword()">
                        <i id="loginEyeIcon" class="bi bi-eye-slash"></i>
                    </span>
                </div>
            </div>

            <button name="login" class="btn btn-primary w-100 py-3 fw-bold">Login</button>
        </form>

        <!-- Google Login Button -->
        <div class="text-center mt-4">
            <p class="text-muted mb-2">Or login with</p>
            <a href="<?php echo $google_auth_url; ?>" class="btn btn-outline-danger w-100 py-2">
                <i class="bi bi-google"></i> Login with Google
            </a>
        </div>

        <div class="text-center mt-3">
            <a href="forgot_password.php" class="opacity-75 small">Forgot Password? </a>
        </div>
        <p class="text-center mt-2 mb-0">
            Don't have an account?
            <a href="signup.php" class="fw-bold">Sign Up</a>
        </p>
    </div>
</div>

<!-- Bootstrap Icons for Google icon & eye icon -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<!-- JavaScript for password toggle -->
<script>
function toggleLoginPassword() {
    const input = document.getElementById('loginPasswordInput');
    const icon = document.getElementById('loginEyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    }
}
</script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 600, once: true });</script>

<?php include "footer.php"; ?>