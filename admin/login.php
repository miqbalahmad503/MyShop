<?php
// admin/login.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config.php";

// If already logged in as admin, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    $checkStmt = mysqli_prepare($conn, "SELECT role FROM users WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($checkStmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($checkStmt);
    $checkRes = mysqli_stmt_get_result($checkStmt);
    $user = $checkRes ? mysqli_fetch_assoc($checkRes) : null;
    mysqli_stmt_close($checkStmt);
    
    if ($user && $user['role'] === 'admin') {
        header("Location: index.php");
        exit();
    }
}

$error = "";

if (isset($_POST['admin_login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = "Email and password are required.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            // Check if admin
            if ($user['role'] !== 'admin') {
                $error = "Access denied! Admin privileges required.";
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                
                header("Location: index.php");
                exit();
            }
        } else {
            $error = "Invalid email or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MyShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (eye icon ke liye) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 420px;
            width: 100%;
        }
        .admin-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.5rem;
        }
        .btn-admin {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border: none;
            color: #000;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
        }
        .btn-admin:hover {
            background: linear-gradient(135deg, #d97706, #b45309);
            color: #000;
        }
        .position-relative .form-control {
            padding-right: 40px; /* eye icon ke liye jagah */
        }
    </style>
</head>
<body>

<div class="admin-login-card">
    <div class="text-center mb-4">
        <div class="admin-icon">⚙️</div>
        <h3 class="fw-bold">Admin Login</h3>
        <p class="text-muted">Restricted area - authorized personnel only</p>
    </div>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <label class="form-label fw-semibold">Admin Email:</label>
            <input type="email" name="email" class="form-control form-control-lg" 
                   placeholder="admin@myshop.com" required
                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Password:</label>
            <div class="position-relative">
                <input type="password" name="password" id="adminPasswordInput" class="form-control form-control-lg" 
                       placeholder="••••••••" required>
                <span class="position-absolute top-50 end-0 translate-middle-y me-3" 
                      style="cursor: pointer; z-index: 10;" 
                      onclick="toggleAdminPassword()">
                    <i id="adminEyeIcon" class="bi bi-eye-slash"></i>
                </span>
            </div>
        </div>

        <button type="submit" name="admin_login" class="btn btn-admin w-100 btn-lg">
             Login as Admin
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="../index.php" class="text-muted text-decoration-none">
            ← Back to Store
        </a>
    </div>
</div>

<script>
function toggleAdminPassword() {
    const input = document.getElementById('adminPasswordInput');
    const icon = document.getElementById('adminEyeIcon');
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>