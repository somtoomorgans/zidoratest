<?php include 'header.php' ?>

<?php

$query = "SELECT * FROM about_us ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $about = mysqli_fetch_assoc($result);
} else {
    $about = [
        'title' => 'About Us',
        'description' => 'No information available.',
        'mission' => 'N/A',
        'vision' => 'N/A',
        'history' => 'N/A'
    ];
}
?>
<br><br><br>
<div class="container py-5">
    <div class="row">
        <div class="col-lg-12 text-center mb-5">
            <h1 class="display-4 fw-bold"><?php echo $about['title']; ?></h1>
            <p class="lead"><?php echo $about['description']; ?></p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-bullseye display-4 text-primary mb-3"></i>
                    <h3 class="h4">Our Mission</h3>
                    <p><?php echo nl2br($about['mission']); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="bi bi-eye display-4 text-primary mb-3"></i>
                    <h3 class="h4">Our Vision</h3>
                    <p><?php echo nl2br($about['vision']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="h4">Our History</h3>
                    <p><?php echo nl2br($about['history']); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include 'footer.php' ?>