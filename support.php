<?php
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $product_type = mysqli_real_escape_string($conn, $_POST['product_type']);
    $issue_category = mysqli_real_escape_string($conn, $_POST['issue_category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $insert_query = "INSERT INTO support_requests (name, email, product_type, issue_category, description) 
                     VALUES ('$name', '$email', '$product_type', '$issue_category', '$description')";
    
    if (mysqli_query($conn, $insert_query)) {
        $success_message = "Your support request has been submitted. We will contact you within 24 hours.";
    } else {
        $error_message = "Sorry, something went wrong. Please try again.";
    }
}
?>
<br><br><br>
<div class="container py-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4 fw-bold">Technical Support</h1>
            <p class="lead">Need help with your device? We're here for you 24/7</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <h3 class="h4 mb-4">Submit a Support Request</h3>
                    
                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="product_type" class="form-label">Product Type *</label>
                                <select class="form-select" id="product_type" name="product_type" required>
                                    <option value="">Select product type</option>
                                    <option value="Smart TV">Smart TV</option>
                                    <option value="Laptop">Laptop</option>
                                    <option value="Smartphone">Smartphone</option>
                                    <option value="Tablet">Tablet</option>
                                    <option value="Audio Device">Audio Device</option>
                                    <option value="Accessories">Accessories</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="issue_category" class="form-label">Issue Category *</label>
                                <select class="form-select" id="issue_category" name="issue_category" required>
                                    <option value="">Select issue category</option>
                                    <option value="Hardware Issue">Hardware Issue</option>
                                    <option value="Software Issue">Software Issue</option>
                                    <option value="Connectivity">Connectivity</option>
                                    <option value="Performance">Performance</option>
                                    <option value="Warranty">Warranty Claim</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Describe your issue *</label>
                            <textarea class="form-control" id="description" name="description" rows="6" 
                                      placeholder="Please provide detailed information about your issue..." required></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the support terms and privacy policy
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Submit Support Request</button>
                    </form>
                </div>
            </div>
            
            <!-- Support Info -->
            <div class="row mt-5">
                <div class="col-md-4 mb-3">
                    <div class="card text-center border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-headset display-4 text-primary"></i>
                            <h5 class="mt-3">Live Chat</h5>
                            <p>Available 24/7</p>
                            <button class="btn btn-outline-primary btn-sm">Start Chat</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-envelope display-4 text-primary"></i>
                            <h5 class="mt-3">Email Support</h5>
                            <p>support@techworld.com</p>
                            <p class="text-muted small">24hr response time</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-telephone display-4 text-primary"></i>
                            <h5 class="mt-3">Phone Support</h5>
                            <p>+1 (555) 123-4567</p>
                            <p class="text-muted small">Mon-Fri, 9AM-8PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>