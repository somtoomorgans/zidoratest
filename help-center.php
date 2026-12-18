<?php
include 'header.php';

if (isset($_GET['id'])) {
    $article_id = mysqli_real_escape_string($conn, $_GET['id']);
    $update_query = "UPDATE help_center SET views = views + 1 WHERE id = '$article_id'";
    mysqli_query($conn, $update_query);
    
    $article_query = "SELECT * FROM help_center WHERE id = '$article_id'";
    $article_result = mysqli_query($conn, $article_query);
    $article = mysqli_fetch_assoc($article_result);
}

// Fetch categories
$categories_query = "SELECT DISTINCT category FROM help_center WHERE category IS NOT NULL AND category != ''";
$categories_result = mysqli_query($conn, $categories_query);

// Fetch recent articles
$recent_query = "SELECT * FROM help_center ORDER BY created_at DESC LIMIT 5";
$recent_result = mysqli_query($conn, $recent_query);
?>
<br><br><br>
<div class="container py-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4 fw-bold">Help Center</h1>
            <p class="lead">Find answers to common questions and troubleshooting guides</p>
            
            <!-- Search Box -->
            <div class="row justify-content-center mt-4">
                <div class="col-md-6">
                    <form method="GET" action="help-center-search.php" class="d-flex">
                        <input class="form-control me-2" type="search" placeholder="Search help articles..." name="q">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['id']) && isset($article)): ?>
        <!-- Single Article View -->
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="help-center.php">Help Center</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Article</li>
                    </ol>
                </nav>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <div class="mb-4">
                            <span class="badge bg-primary"><?php echo $article['category']; ?></span>
                            <span class="text-muted ms-2">
                                <i class="bi bi-eye"></i> <?php echo $article['views']; ?> views
                            </span>
                        </div>
                        
                        <h1 class="h2 mb-4"><?php echo $article['title']; ?></h1>
                        
                        <div class="article-content">
                            <?php echo nl2br($article['content']); ?>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                Last updated: <?php echo date('F j, Y', strtotime($article['updated_at'])); ?>
                            </div>
                            <div>
                                <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                                    <i class="bi bi-printer"></i> Print
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Articles List View -->
        <div class="row">
            <!-- Categories -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Categories</h5>
                        <ul class="list-unstyled">
                            <?php
                            if ($categories_result && mysqli_num_rows($categories_result) > 0) {
                                while($category = mysqli_fetch_assoc($categories_result)) {
                                    $cat_count_query = "SELECT COUNT(*) as count FROM help_center WHERE category = '" . mysqli_real_escape_string($conn, $category['category']) . "'";
                                    $cat_count_result = mysqli_query($conn, $cat_count_query);
                                    $cat_count = mysqli_fetch_assoc($cat_count_result);
                            ?>
                                <li class="mb-2">
                                    <a href="?category=<?php echo urlencode($category['category']); ?>" class="text-decoration-none">
                                        <?php echo $category['category']; ?>
                                        <span class="badge bg-secondary float-end"><?php echo $cat_count['count']; ?></span>
                                    </a>
                                </li>
                            <?php
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
                
                <!-- Recent Articles -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h5 class="card-title">Recent Articles</h5>
                        <ul class="list-unstyled">
                            <?php
                            if ($recent_result && mysqli_num_rows($recent_result) > 0) {
                                while($recent = mysqli_fetch_assoc($recent_result)) {
                            ?>
                                <li class="mb-2">
                                    <a href="help-center.php?id=<?php echo $recent['id']; ?>" class="text-decoration-none">
                                        <?php echo $recent['title']; ?>
                                    </a>
                                    <small class="d-block text-muted"><?php echo date('M d, Y', strtotime($recent['created_at'])); ?></small>
                                </li>
                            <?php
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Articles -->
            <div class="col-lg-9">
                <div class="row">
                    <?php
                    $help_query = "SELECT * FROM help_center ORDER BY views DESC";
                    $help_result = mysqli_query($conn, $help_query);
                    
                    if ($help_result && mysqli_num_rows($help_result) > 0) {
                        while($help = mysqli_fetch_assoc($help_result)) {
                    ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="mb-2">
                                    <span class="badge bg-primary"><?php echo $help['category']; ?></span>
                                </div>
                                <h5 class="card-title"><?php echo $help['title']; ?></h5>
                                <p class="card-text text-muted"><?php echo substr($help['content'], 0, 150); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="help-center.php?id=<?php echo $help['id']; ?>" class="btn btn-outline-primary btn-sm">Read More</a>
                                    <small class="text-muted">
                                        <i class="bi bi-eye"></i> <?php echo $help['views']; ?> views
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                        }
                    } else {
                        echo '<div class="col-12"><p class="text-center">No help articles available.</p></div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>