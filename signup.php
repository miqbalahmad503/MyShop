<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

// ========== GOOGLE OAUTH CONFIG ==========
$google_client_id = '484770203663-0tlr21715m74ugilpcu5ul5pdv6mr49r.apps.googleusercontent.com';   // <-- apna Client ID
$google_redirect_uri = 'http://localhost/ecommerce/google_callback.php';
$state = bin2hex(random_bytes(16));
$_SESSION['google_state'] = $state;

$google_auth_url = 'https://accounts.google.com/o/oauth2/auth?' . http_build_query([
    'client_id'     => $google_client_id,
    'redirect_uri'  => $google_redirect_uri,
    'response_type' => 'code',
    'scope'         => 'email profile',
    'access_type'   => 'online',
    'prompt'        => 'select_account',
    'state'         => $state
]);
// =========================================================

$message = "";
$error = "";

if (isset($_POST['signup'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $passwordRaw = (string)($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $passwordRaw === '') {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif (strlen($passwordRaw) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        $checkResult = mysqli_stmt_get_result($check);
        $exists = ($checkResult && mysqli_fetch_assoc($checkResult)) ? true : false;
        mysqli_stmt_close($check);

        if ($exists) {
            $error = "This email is already registered. Please login.";
        } else {
            $passwordHash = password_hash($passwordRaw, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            if (!$stmt) {
                $error = "Database error. Please try again.";
            } else {
                mysqli_stmt_bind_param($stmt, "sss", $name, $email, $passwordHash);
                $ok = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if ($ok) {
                    $message = "Signup successful! You can login now.";
                    // 🆕 Send welcome email
                    require_once "send_email.php";
                    sendWelcomeEmail($email, $name);
                } else {
                    $error = "Signup failed. Please try again.";
                }
            }
        }
    }
}

include "header.php";
?>

<div class="container mt-5" style="max-width: 480px;" data-aos="zoom-in">
    <div class="card p-4">
        <div class="text-center mb-4">
            <div style="font-size: 3rem;"><h2>Welcome</h2></div>
            <h3 class="fw-bold">Create Account</h3>
            <p class="opacity-75">Join us and start shopping</p>
        </div>

        <?php if ($message !== ""): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($message); ?>
                <div class="mt-2">
                    <a class="btn btn-sm btn-primary" href="login.php">Go to Login</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="on">
            <div class="mb-3">
                <label class="form-label">Full Name:</label>
                <input type="text" name="name" class="form-control" required 
                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                       placeholder="John Doe">
            </div>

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
                    <input type="password" name="password" id="passwordInput" class="form-control" required 
                           placeholder="Min 6 characters" minlength="6">
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" 
                          style="cursor: pointer; z-index: 10;" 
                          onclick="togglePassword()">
                        <i id="eyeIcon" class="bi bi-eye-slash"></i>
                    </span>
                </div>
            </div>

            <button name="signup" class="btn btn-success w-100 py-3 fw-bold">Create Account</button>
        </form>

        <!-- GOOGLE SIGNUP BUTTON -->
        <div class="text-center mt-3">
            <p class="text-muted mb-2">Or sign up with</p>
            <a href="<?php echo $google_auth_url; ?>" class="btn btn-outline-danger w-100 py-2">
                <i class="bi bi-google"></i> Continue with Google
            </a>
        </div>

        <p class="text-center mt-4 mb-0">
            Already have an account?
            <a href="login.php" class="fw-bold">Login</a>
        </p>
    </div>
</div>

<!-- JavaScript for password toggle -->
<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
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

<!-- Bootstrap Icons (if not already in header) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 600, once: true });</script>

<?php include "footer.php"; ?>