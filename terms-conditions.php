<?php
include 'header.php';

$query = "SELECT * FROM terms_conditions ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $terms = mysqli_fetch_assoc($result);
} else {
    $terms = [
        'title' => 'Terms and Conditions',
        'content' => 'No terms and conditions available.',
        'last_updated' => date('Y-m-d'),
        'version' => '1.0'
    ];
}
?>
<br><br><br>
<div class="container py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold"><?php echo $terms['title']; ?></h1>
                        <p class="text-muted">
                            Last Updated: <?php echo date('F j, Y', strtotime($terms['last_updated'])); ?>
                            <br>Version: <?php echo $terms['version']; ?>
                        </p>
                    </div>
                    
                    <div class="terms-content">
                        <?php echo nl2br($terms['content']); ?>
                    </div>
                    
                    <hr class="my-5">
                    
                    <div class="text-center">
                        <p class="fw-bold">By using our services, you agree to these terms and conditions.</p>
                        <p class="text-muted">For any questions regarding these terms, please contact us at support@arigohub.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>