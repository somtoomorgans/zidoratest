<?php
include 'header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
    $recaptchaValid = false;
    
    if (!empty($recaptchaResponse)) {
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => RECAPTCHA_SECRET_KEY,
            'response' => $recaptchaResponse,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];
        
        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            ]
        ];
        
        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        $recaptcha = json_decode($result);
        // $recaptchaValid = $recaptcha->success && $recaptcha->score >= 0.5;
        $recaptchaValid = $recaptcha->success;
    }
    
    if (!$recaptchaValid) {
        $_SESSION['recaptcha_error'] = "Please complete the reCAPTCHA verification / something went wrong with reCAPTCHA.";
        $_SESSION['form_data'] = $_POST;
        header("Location: login");
        exit();
    }else{
        $_SESSION['recaptcha_error'] = '';
    }
        
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Check if account is active
        if ($user['status'] !== '1') {
            $error = "Please verify your email before logging in.";
        } elseif (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['is_admin'] = $user['is_admin'];
            $_SESSION['logged_in'] = true;
            $_SESSION['admin_logged_in'] = 1;
            
            // Redirect based on user role
            // if ($user['is_admin'] == 1) {
            //     header("Location: admin/index.php");
            // } else {
                header("Location: users/dashboard");
            // }
            exit();
        } else {
            $error = "Invalid email or password";
        }
    } else {
        $error = "Invalid email or password";
    }
}
?>

    <style>
        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        .login-title {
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
        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .forgot-password {
            text-align: right;
            margin-top: 10px;
        }
        .forgot-password a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        .forgot-password a:hover {
            color: #667eea;
            text-decoration: underline;
        }
    </style>
<br><br><br><br><br><br>
    <div class="login-card">
        <h1 class="login-title">Login</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Email Address *</label>
                <input type="email" class="form-control" name="email" required
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password *</label>
                <div style="position: relative;">
                    <input type="password" class="form-control" id="password" name="password" required>
                    <button type="button" id="togglePassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer;">
                        👁️
                    </button>
                </div>
            
                            
                            
                <div class="forgot-password">
                    <a href="forgot-password.php">Forgot Password?</a>
                </div>
            </div>
            
            <div class="mb-3">
                <div class="g-recaptcha" data-sitekey="6Lf3XXMsAAAAAH_zu_SQjKJwEVPTVyOFypEZisCL"></div>
                <?php if(isset($_SESSION['recaptcha_error'])): ?>
                    <div class="text-danger small mt-1"><?php echo $_SESSION['recaptcha_error']; ?></div>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        
        <div class="register-link">
            Don't have an account? <a href="register.php">Create Account</a>
        </div>
    </div>
    
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Optional: Change the eye icon when toggling
            this.textContent = type === 'password' ? '👁️' : '👁️‍🗨️';
        });
    </script>
<?php include 'footer.php' ?>