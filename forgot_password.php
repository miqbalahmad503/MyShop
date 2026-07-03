<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

$message = '';
$messageType = '';

if (isset($_POST['send_reset'])) {
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "danger";
    } else {
        // Check if email exists
        $stmt = mysqli_prepare($conn, "SELECT id, name FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);

        if ($user) {
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Save token in database
            $updateStmt = mysqli_prepare($conn, 
                "UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?"
            );
            mysqli_stmt_bind_param($updateStmt, "ssi", $token, $expires, $user['id']);
            mysqli_stmt_execute($updateStmt);
            mysqli_stmt_close($updateStmt);

            // In production: Send email with reset link
            // Send real email
$subject = "Password Reset - MyShop";
$message_body = "Hello {$user['name']},\n\n";
$message_body .= "Click here to reset your password:\n";
$message_body .= "http://yourdomain.com/reset_password.php?token=$token\n\n";
$message_body .= "This link expires in 1 hour.\n";
$message_body .= "If you didn't request this, ignore this email.\n";

$headers = "From: noreply@myshop.com\r\n";
$headers .= "Reply-To: support@myshop.com\r\n";

mail($email, $subject, $message_body, $headers);
            // mail($email, "Password Reset", "Click here: http://localhost/ecommerce/reset_password.php?token=$token");
            
            // 🆕 Send reset email
require_once "send_email.php";
$reset_link = "http://localhost/ecommerce/reset_password.php?token=" . $token;
sendPasswordResetEmail($email, $user['name'], $reset_link);

// Show message
$message = "✅ Password reset link has been sent to your email!";
$messageType = "success";
            
            $message = "✅ Password reset link generated!<br><br>
                       <strong>Development Mode:</strong><br>
                       <a href='$reset_link' class='btn btn-warning btn-sm mt-2'>Click here to reset password</a><br>
                       <small class='text-muted mt-2 d-block'>Link: $reset_link</small>";
            $messageType = "success";
        } else {
            // Don't reveal if email exists or not (security)
            $message = "If that email exists, a reset link has been sent.";
            $messageType = "info";
        }
    }
}

include "header.php";
?>

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark text-center">
            <h4 class="mb-0">🔐 Forgot Password</h4>
        </div>
        <div class="card-body">
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <p class="text-muted mb-3">
                Enter your email address and we'll send you a link to reset your password.
            </p>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">📧 Email Address</label>
                    <input type="email" name="email" class="form-control" 
                           placeholder="you@example.com" required>
                </div>

                <button type="submit" name="send_reset" class="btn btn-warning w-100">
                    Send Reset Link
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="login.php">← Back to Login</a>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>