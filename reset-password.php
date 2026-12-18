<?php include 'header.php'; ?>
<?php
session_start();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate passwords
    if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (!isStrongPassword($password)) {
        $error = "Password must include uppercase, lowercase, numbers and special characters";
    } else {
        // Check if token is valid and not expired
        $result = mysqli_query($conn, "SELECT id, dated FROM users WHERE email = '$email' AND token = '$token'");
        
        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            $token_time = strtotime($user['dated']);
            $current_time = time();
            
            // Check if token is expired (1 hour)
            if (($current_time - $token_time) > 3600) {
                $error = "Reset link has expired. Please request a new one.";
            } else {
                // Update password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_query = "UPDATE users SET password = '$hashed_password', token = NULL WHERE email = '$email'";
                
                if (mysqli_query($conn, $update_query)) {
                    $success = "Password reset successfully! You can now <a href='login.php'>login</a> with your new password.";
                } else {
                    $error = "Failed to reset password. Please try again.";
                }
            }
        } else {
            $error = "Invalid reset link. Please request a new password reset.";
        }
    }
} else {
    // Check token from URL
    if (!isset($_GET['token']) || !isset($_GET['email'])) {
        $error = "Invalid reset link.";
    }
}

?>

    <style>
        .reset-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
        }
        .reset-title {
            text-align: center;
            font-weight: 700;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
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
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            z-index: 2;
        }
        .password-input {
            position: relative;
        }
        .form-text {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
    </style>
<br><br><br>
    <div class="reset-card">
        <h1 class="reset-title">Reset Password</h1>
        
        <?php if ($error && !isset($_POST['password'])): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <div class="text-center">
                <a href="forgot-password.php" class="btn btn-primary">Request New Reset Link</a>
            </div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!$error && !$success && isset($_GET['token'])): ?>
            <form method="POST" action="">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token']); ?>">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($_GET['email']); ?>">
                
                <div class="mb-3 password-input">
                    <label class="form-label">New Password *</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        👁️
                    </button>
                    <div class="form-text">Must be at least 8 characters with uppercase, lowercase, number, and special character</div>
                </div>
                
                <div class="mb-4 password-input">
                    <label class="form-label">Confirm New Password *</label>
                    <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                        👁️
                    </button>
                </div>
                
                <button type="submit" class="btn btn-primary">Reset Password</button>
            </form>
        <?php endif; ?>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const button = input.nextElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = '👁️‍🗨️';
            } else {
                input.type = 'password';
                button.textContent = '👁️';
            }
        }
        
        document.querySelector('form')?.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long!');
                return false;
            }
            
            const hasUpperCase = /[A-Z]/.test(password);
            const hasLowerCase = /[a-z]/.test(password);
            const hasNumbers = /\d/.test(password);
            const hasSpecial = /[^A-Za-z0-9]/.test(password);
            
            if (!(hasUpperCase && hasLowerCase && hasNumbers && hasSpecial)) {
                e.preventDefault();
                alert('Password must include uppercase, lowercase, numbers and special characters!');
                return false;
            }
        });
    </script>
<?php include 'footer.php' ?>