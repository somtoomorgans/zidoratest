<?php
include 'header.php';

$errors = [];
$success = '';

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
        $errors[] = $_SESSION['recaptcha_error'];
        $_SESSION['form_data'] = $_POST;
        header("Location: login");
        exit();
    }else{
        $_SESSION['recaptcha_error'] = '';
        $errors[] = $_SESSION['recaptcha_error'];
    }
    
    
    // Sanitize inputs
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    
    // Validation
    if (empty($first_name) || empty($last_name)) {
        $errors[] = "First name and last name are required";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }
    
    // Check if email exists
    $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $errors[] = "Email already exists. Please use a different email.";
    }
    
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Check for strong password
    if (!isStrongPassword($password)) {
        $errors[] = "Password must include uppercase, lowercase, numbers and special characters";
    }
    
    if (empty($errors)) {
        // Generate token for email verification
        $token = bin2hex(random_bytes(32));
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $dated = date('Y-m-d H:i:s');
        
        // Insert user
        $sql = "INSERT INTO users (first_name, last_name, email, phone, password, gender, dob, token, status, dated) 
                VALUES ('$first_name', '$last_name', '$email', '$phone', '$hashed_password', '$gender', '$dob', '$token', '0', '$dated')";
        
        if (mysqli_query($conn, $sql)) {
            $user_id = mysqli_insert_id($conn);
            
            // Send verification email
            $verification_link = "http://yourdomain.com/verify.php?token=$token&email=$email";
            $subject = "Verify Your Account";
            $message = "Hello $first_name,\n\nPlease verify your account by clicking the link below:\n\n$verification_link\n\nThank you!";
            $headers = "From: noreply@yourdomain.com";
            
            // Uncomment to send email (configure mail server first)
            // mail($email, $subject, $message, $headers);
            
            // Set session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            $_SESSION['logged_in'] = true;
            
            $success = "Registration successful! Please check your email to verify your account.";
            
            // Redirect to dashboard or home page
            header("Location: users/dashboard");
            exit();
        } else {
            $errors[] = "Registration failed: " . mysqli_error($conn);
        }
    }
}

?>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        .register-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }
        .register-title {
            text-align: center;
            font-weight: 700;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .form-control {
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
        }
        .form-label {
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 14px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .password-strength {
            height: 5px;
            background: #e0e0e0;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }
        .strength-meter {
            height: 100%;
            width: 0;
            transition: width 0.3s, background 0.3s;
        }
        .form-text {
            font-size: 13px;
            color: #666;
        }
        .alert {
            border-radius: 8px;
            border: none;
            padding: 12px 15px;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .gender-options {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }
        .gender-option {
            flex: 1;
        }
        .gender-option input {
            display: none;
        }
        .gender-option label {
            display: block;
            padding: 10px;
            text-align: center;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .gender-option input:checked + label {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            font-weight: 500;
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
        }
        .password-input {
            position: relative;
        }
    </style>
    
    <br><br><br>

    <div class="register-container">
        <div class="register-card">
            <h1 class="register-title">Create Account</h1>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name *</label>
                        <input type="text" class="form-control" name="first_name" required 
                               value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name *</label>
                        <input type="text" class="form-control" name="last_name" required
                               value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email Address *</label>
                    <input type="email" class="form-control" name="email" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" name="phone"
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    <div class="form-text">Optional</div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender *</label>
                        <div class="gender-options">
                            <div class="gender-option">
                                <input type="radio" name="gender" value="male" id="male" checked>
                                <label for="male">Male</label>
                            </div>
                            <div class="gender-option">
                                <input type="radio" name="gender" value="female" id="female">
                                <label for="female">Female</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" name="dob"
                               value="<?php echo isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : ''; ?>">
                        <div class="form-text">Optional</div>
                    </div>
                </div>
                
                <div class="mb-3 password-input">
                    <label class="form-label">Password *</label>
                    <input type="password" class="form-control" id="password" name="password" required
                           onkeyup="checkPasswordStrength(this.value)">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        👁️
                    </button>
                    <div class="password-strength">
                        <div class="strength-meter" id="strengthMeter"></div>
                    </div>
                    <div class="form-text">Must be at least 8 characters with uppercase, lowercase, number, and special character</div>
                </div>
                
                <div class="mb-3 password-input">
                    <label class="form-label">Confirm Password *</label>
                    <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                        👁️
                    </button>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and <a href="privacy.php" target="_blank">Privacy Policy</a>
                    </label>
                </div>
                
                <div class="mb-3">
                    <div class="g-recaptcha" data-sitekey="6Lf3XXMsAAAAAH_zu_SQjKJwEVPTVyOFypEZisCL"></div>
                    <?php if(isset($_SESSION['recaptcha_error'])): ?>
                        <div class="text-danger small mt-1"><?php echo $_SESSION['recaptcha_error']; ?></div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Create Account</button>
            </form>
            
            <div class="login-link">
                Already have an account? <a href="login.php">Sign In</a>
            </div>
        </div>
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
        
        function checkPasswordStrength(password) {
            const meter = document.getElementById('strengthMeter');
            let strength = 0;
            
            // Check length
            if (password.length >= 8) strength += 25;
            
            // Check for uppercase
            if (/[A-Z]/.test(password)) strength += 25;
            
            // Check for lowercase
            if (/[a-z]/.test(password)) strength += 25;
            
            // Check for numbers and special characters
            if (/[0-9]/.test(password)) strength += 12.5;
            if (/[^A-Za-z0-9]/.test(password)) strength += 12.5;
            
            // Update meter
            meter.style.width = strength + '%';
            
            // Update color
            if (strength < 50) {
                meter.style.backgroundColor = '#ff4757'; // Red
            } else if (strength < 75) {
                meter.style.backgroundColor = '#ffa502'; // Orange
            } else {
                meter.style.backgroundColor = '#2ed573'; // Green
            }
        }
        
        document.querySelector('form').addEventListener('submit', function(e) {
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
            
            // Check password strength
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
<?php include 'footer.php'; ?>