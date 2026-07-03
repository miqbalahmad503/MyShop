<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

$message = '';
$messageType = '';
$token_valid = false;
$user_id = 0;

// Get token from URL
$token = $_GET['token'] ?? '';

if (empty($token) || strlen($token) !== 64) {
    $message = "Invalid or missing reset token.";
    $messageType = "danger";
} else {
    // Verify token
    $stmt = mysqli_prepare($conn, 
        "SELECT id, name, reset_expires FROM users WHERE reset_token = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($stmt);

    if (!$user) {
        $message = "Invalid reset token.";
        $messageType = "danger";
    } elseif (strtotime($user['reset_expires']) < time()) {
        $message = "Reset link has expired. Please request a new one.";
        $messageType = "danger";
        
        // Clear expired token
        $clearStmt = mysqli_prepare($conn, "UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE id = ?");
        mysqli_stmt_bind_param($clearStmt, "i", $user['id']);
        mysqli_stmt_execute($clearStmt);
        mysqli_stmt_close($clearStmt);
    } else {
        $token_valid = true;
        $user_id = $user['id'];
        $user_name = $user['name'];
    }
}

// Handle password reset
if (isset($_POST['reset_password']) && $token_valid) {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    $errors = [];
    
    if (strlen($new_password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    
    if ($new_password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    
    if (empty($errors)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        
        $updateStmt = mysqli_prepare($conn, 
            "UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?"
        );
        mysqli_stmt_bind_param($updateStmt, "si", $hashed, $user_id);
        
        if (mysqli_stmt_execute($updateStmt)) {
            $message = "✅ Password reset successful! You can now login.";
            $messageType = "success";
            $token_valid = false; // Hide form
        } else {
            $message = "Failed to reset password. Please try again.";
            $messageType = "danger";
        }
        mysqli_stmt_close($updateStmt);
    } else {
        $message = implode("<br>", $errors);
        $messageType = "danger";
    }
}

include "header.php";
?>

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow">
        <div class="card-header bg-success text-white text-center">
            <h4 class="mb-0">🔒 Reset Password</h4>
        </div>
        <div class="card-body">
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($token_valid): ?>
                <p class="mb-3">
                    Resetting password for: <strong><?php echo htmlspecialchars($user_name); ?></strong>
                </p>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" 
                               required minlength="6" placeholder="Min 6 characters">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" 
                               required placeholder="Re-enter password">
                    </div>

                    <button type="submit" name="reset_password" class="btn btn-success w-100">
                        Reset Password
                    </button>
                </form>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="login.php">← Back to Login</a>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>