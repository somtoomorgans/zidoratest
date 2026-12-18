<?php
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $insert_query = "INSERT INTO contact_messages (name, email, subject, message) 
                     VALUES ('$name', '$email', '$subject', '$message')";
    
    if (mysqli_query($conn, $insert_query)) {
        $success_message = "Thank you for contacting us! We will get back to you soon.";
    } else {
        $error_message = "Sorry, something went wrong. Please try again.";
    }
}

$contact_query = "SELECT * FROM contact_info ORDER BY id DESC LIMIT 1";
$contact_result = mysqli_query($conn, $contact_query);
$contact = mysqli_fetch_assoc($contact_result);
?>
<br><br><br>
<div class="container py-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4 fw-bold">Contact Us</h1>
            <p class="lead">Get in touch with our team</p>
        </div>
    </div>

    <div class="row">
        <!-- Contact Information -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h3 class="h4 mb-4">Contact Information</h3>
                    
                    <div class="contact-info">
                        <div class="d-flex mb-4">
                            <i class="bi bi-geo-alt-fill text-primary fs-4 me-3"></i>
                            <div>
                                <h5 class="h6 mb-1">Address</h5>
                                <p class="mb-0"><?php echo nl2br($contact['address']); ?></p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <i class="bi bi-telephone-fill text-primary fs-4 me-3"></i>
                            <div>
                                <h5 class="h6 mb-1">Phone</h5>
                                <p class="mb-0"><?php echo $contact['phone']; ?></p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <i class="bi bi-envelope-fill text-primary fs-4 me-3"></i>
                            <div>
                                <h5 class="h6 mb-1">Email</h5>
                                <p class="mb-0"><?php echo $contact['email']; ?></p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <i class="bi bi-clock-fill text-primary fs-4 me-3"></i>
                            <div>
                                <h5 class="h6 mb-1">Working Hours</h5>
                                <p class="mb-0"><?php echo nl2br($contact['working_hours']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="h4 mb-4">Send us a Message</h3>
                    
                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Your Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Your Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject">
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Map -->
    <?php if (!empty($contact['map_embed'])): ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <iframe src="<?php echo $contact['map_embed']; ?>" 
                            width="100%" 
                            height="450" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>