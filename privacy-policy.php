<?php
include 'header.php';

$query = "SELECT * FROM privacy_policy ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $policy = mysqli_fetch_assoc($result);
} else {
    $policy = [
        'title' => 'Privacy Policy',
        'content' => 'No privacy policy available.',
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
                        <h1 class="display-4 fw-bold"><?php echo $policy['title']; ?></h1>
                        <p class="text-muted">
                            Last Updated: <?php echo date('F j, Y', strtotime($policy['last_updated'])); ?>
                            <br>Version: <?php echo $policy['version']; ?>
                        </p>
                    </div>
                    
                    <div class="policy-content">
                        <?php echo nl2br($policy['content']); ?>
                    </div>
                    
                    <hr class="my-5">
                    
                    <div class="text-center text-muted">
                        <p>If you have any questions about our Privacy Policy, please contact us at support@arigohub.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>