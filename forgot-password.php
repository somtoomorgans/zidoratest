<?php
include 'header.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    if (empty($email)) {
        $error = "Please enter your email address";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } else {
        // Check if email exists
        $result = mysqli_query($conn, "SELECT id, first_name FROM users WHERE email = '$email'");
        
        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            $user_id = $user['id'];
            $first_name = $user['first_name'];
            
            // Generate reset token
            $reset_token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token in database
            mysqli_query($conn, "UPDATE users SET token = '$reset_token', dated = '$expiry' WHERE id = $user_id");
            
            // Send reset email
            $reset_link = "http://arigohub.com/reset-password.php?token=$reset_token&email=$email";
            $subject = "Password Reset Request";
            $message_body = "Hello $first_name,\n\n";
            $message_body .= "You requested to reset your password. Click the link below to reset it:\n\n";
            $message_body .= "$reset_link\n\n";
            $message_body .= "This link will expire in 1 hour.\n\n";
            $message_body .= "If you didn't request this, please ignore this email.\n\n";
            $message_body .= "Best regards,\nYour Website Team";
            
            $headers = "From: info@arigohub.com";
            
            // Uncomment to send email
            if (mail($email, $subject, $message_body, $headers)) {
                $message = "Password reset link has been sent to your email!";
            } else {
                $error = "Failed to send email. Please try again.";
            }
            
            // For demo purposes, show the link
            $message = "Password reset link (demo): <a href='$reset_link'>$reset_link</a><br><br>";
            $message .= "In production, this would be sent to your email.";
            
        } else {
            $error = "No account found with that email address";
        }
    }
}
?>
<br><br><br><br>
    <style>

        .forgot-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
        }
        .forgot-title {
            text-align: center;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .forgot-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .form-control {
            padding: 14px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 14px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
            width: 100%;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .alert {
            border-radius: 8px;
            border: none;
            padding: 12px 15px;
        }
        .back-to-login {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .back-to-login a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .back-to-login a:hover {
            text-decoration: underline;
        }
        .reset-instructions {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }
        .reset-instructions ul {
            padding-left: 20px;
            margin-bottom: 0;
        }
        .reset-instructions li {
            margin-bottom: 5px;
        }
    </style>

    <div class="forgot-card">
        <h1 class="forgot-title">Forgot Password</h1>
        <p class="forgot-subtitle">Enter your email to reset your password</p>
        
        <div class="reset-instructions">
            <strong>Instructions:</strong>
            <ul>
                <li>Enter the email address associated with your account</li>
                <li>We'll send you a password reset link</li>
                <li>Click the link in the email to reset your password</li>
                <li>The link expires in 1 hour</li>
            </ul>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-4">
                <label for="email" class="form-label">Email Address *</label>
                <input type="email" class="form-control" id="email" name="email" required
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <button type="submit" class="btn btn-primary">Send Reset Link</button>
        </form>
        
        <div class="back-to-login">
            <a href="login.php">← Back to Login</a>
        </div>
    </div>
<?php include 'footer.php'; ?>