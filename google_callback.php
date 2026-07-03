<?php
session_start();
require_once "config.php";

$google_client_id = 'YOUR_GOOGLE_CLIENT_ID';
$google_client_secret = 'YOUR_GOOGLE_CLIENT_SECRET';
$redirect_uri = 'http://localhost/ecommerce/google_callback.php';

// Verify state
if (!isset($_GET['state']) || $_GET['state'] !== $_SESSION['google_state']) {
    die('Invalid state');
}

// Exchange authorization code for tokens
if (isset($_GET['code'])) {
    $code = $_GET['code'];

    $token_url = 'https://oauth2.googleapis.com/token';
    $post_fields = [
        'code' => $code,
        'client_id' => $google_client_id,
        'client_secret' => $google_client_secret,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code'
    ];

    $ch = curl_init($token_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_fields));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $token_data = json_decode($response, true);
    
    if (isset($token_data['access_token'])) {
        // Get user info
        $userinfo_url = 'https://www.googleapis.com/oauth2/v1/userinfo?access_token=' . $token_data['access_token'];
        $userinfo = json_decode(file_get_contents($userinfo_url), true);
        
        if (isset($userinfo['email'])) {
            $email = $userinfo['email'];
            $name = $userinfo['name'];
            $google_id = $userinfo['id'];
            
            // Check if user exists by google_id or email
            $stmt = mysqli_prepare($conn, "SELECT id, name, email, password FROM users WHERE google_id = ? OR email = ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, "ss", $google_id, $email);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $user = $res ? mysqli_fetch_assoc($res) : null;
            mysqli_stmt_close($stmt);
            
            if ($user) {
                // Update google_id if not set
                if (empty($user['google_id'])) {
                    $update = mysqli_prepare($conn, "UPDATE users SET google_id = ? WHERE id = ?");
                    mysqli_stmt_bind_param($update, "si", $google_id, $user['id']);
                    mysqli_stmt_execute($update);
                    mysqli_stmt_close($update);
                }
                $user_id = $user['id'];
                $user_name = $user['name'];
            } else {
                // Create new user
                $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role, google_id) VALUES (?, ?, '', 'user', ?)");
                mysqli_stmt_bind_param($stmt, "sss", $name, $email, $google_id);
                mysqli_stmt_execute($stmt);
                $user_id = mysqli_insert_id($conn);
                $user_name = $name;
                mysqli_stmt_close($stmt);
            }
            
            // Login
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $user_name;
            header("Location: index.php");
            exit();
        }
    }
}

// If something fails
header("Location: login.php?error=google_login_failed");
exit();