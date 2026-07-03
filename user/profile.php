<?php
// user/profile.php
require_once "user_auth.php";

$message = '';
$messageType = '';

// Update Profile
if(isset($_POST['update_profile'])) {
    $new_name = trim($_POST['name'] ?? '');
    $new_email = trim($_POST['email'] ?? '');
    
    $errors = [];
    
    if(empty($new_name)) $errors[] = "Name is required.";
    if(empty($new_email)) $errors[] = "Email is required.";
    if(!filter_var($new_email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    
    // Check duplicate email (excluding current user)
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
    mysqli_stmt_bind_param($check, "si", $new_email, $user_id);
    mysqli_stmt_execute($check);
    $checkRes = mysqli_stmt_get_result($check);
    if($checkRes && mysqli_fetch_assoc($checkRes)) {
        $errors[] = "Email already in use by another account.";
    }
    mysqli_stmt_close($check);
    
    if(empty($errors)) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $new_name, $new_email, $user_id);
        
        if(mysqli_stmt_execute($stmt)) {
            $_SESSION['user_name'] = $new_name;
            $message = "Profile updated successfully!";
            $messageType = "success";
        } else {
            $message = "Update failed. Try again.";
            $messageType = "danger";
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = implode("<br>", $errors);
        $messageType = "danger";
    }
}

// Change Password
if(isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    $errors = [];
    
    // Get current password hash
    $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $userData = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
    
    if(!$userData || !password_verify($current_password, $userData['password'])) {
        $errors[] = "Current password is incorrect.";
    }
    
    if(strlen($new_password) < 6) {
        $errors[] = "New password must be at least 6 characters.";
    }
    
    if($new_password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    
    if(empty($errors)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $hashed, $user_id);
        
        if(mysqli_stmt_execute($stmt)) {
            $message = "Password changed successfully!";
            $messageType = "success";
        } else {
            $message = "Password change failed.";
            $messageType = "danger";
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = implode("<br>", $errors);
        $messageType = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - MyShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include "../header.php"; ?>

<div class="container mt-4" style="max-width: 700px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>👤 My Profile</h2>
        <a href="dashboard.php" class="btn btn-outline-dark">← Dashboard</a>
    </div>

    <?php if($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Edit Profile -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Profile</h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required
                           value="<?php echo htmlspecialchars($user_name); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required
                           value="<?php echo htmlspecialchars($user_email); ?>">
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
    </div>

    <!-- Change Password -->
    <div class="card shadow mb-5">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">🔒 Change Password</h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required minlength="6">
                    <small class="text-muted">Minimum 6 characters</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" name="change_password" class="btn btn-warning">Change Password</button>
            </form>
        </div>
    </div>
</div>

<?php include "../footer.php"; ?>