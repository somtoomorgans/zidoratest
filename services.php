<?php
include 'header.php';

$query = "SELECT * FROM services WHERE is_active = 1";
$result = mysqli_query($conn, $query);
?>
<br><br><br>
<div class="container py-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4 fw-bold">Our Services</h1>
            <p class="lead">Comprehensive electronic solutions tailored to your needs</p>
        </div>
    </div>

    <div class="row">
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            while($service = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="icon-box mb-4">
                        <i class="bi <?php echo $service['icon']; ?> display-1 text-primary"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3"><?php echo $service['service_name']; ?></h3>
                    <p class="card-text"><?php echo nl2br($service['description']); ?></p>
                    <div class="price-tag mt-4">
                        <?php if($service['price'] > 0) { ?>
                            <h5 class="text-primary fw-bold">$<?php echo number_format($service['price'], 2); ?></h5>
                            <span class="text-muted">One-time fee</span>
                        <?php } else { ?>
                            <h5 class="text-success fw-bold">Free</h5>
                            <span class="text-muted">Included with purchase</span>
                        <?php } ?>
                    </div>
                    <button class="btn btn-primary mt-4">Learn More</button>
                </div>
            </div>
        </div>
        <?php
            }
        } else {
            echo '<div class="col-12 text-center"><p>No services available at the moment.</p></div>';
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>