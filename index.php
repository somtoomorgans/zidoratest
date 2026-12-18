<?php include 'header.php'; ?>

    <!-- Home Page -->
    <div id="homePage" class="page active">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="floating-shape shape-1"></div>
            <div class="floating-shape shape-2"></div>
            <div class="floating-shape shape-3"></div>
            <div class="hero-content">
                <h1>Welcome to the Future</h1>
                <p>Discover Amazing Products</p>
                <a href="#categories" class="cta-button">Explore Now</a>
            </div>
        </section>
        
        
        
        <div id="categories">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM landing_categories WHERE is_active = 1 ORDER BY order_position ASC");
            if ($result && mysqli_num_rows($result) > 0) {
                $counter = 0;
                while ($row = mysqli_fetch_array($result)) {
                    // Fix: Use $row instead of $category
                    $category = $row; // You can also just use $row directly
            ?>
                    <section class="category-section">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="category-contentt">
                                        <div class="row">
                                            <?php if ($counter % 2 == 0): ?>
                                            <!-- Even numbered categories (0, 2, 4...): Image on right -->
                                            <div class="col-md-6 mb-4">
                                                <h2 class="category-title"><?php echo htmlspecialchars($row['title']); ?></h2>
                                                <p class="category-description">
                                                    <?php echo html_entity_decode($row['description']); ?>
                                                </p>
                                                <a href="<?php echo htmlspecialchars($row['button_link']); ?>" onclick="<?php echo htmlspecialchars($row['onclick_function']); ?>" class="explore-btn">
                                                    <?php echo htmlspecialchars($row['button_text']); ?>
                                                </a>
                                            </div>
                                            <div class="col-md-6">
                                                <img src="uploads/<?php echo htmlspecialchars($row['image_filename']); ?>" 
                                                     alt="<?php echo htmlspecialchars($row['title']); ?>" 
                                                     class="category-image">
                                            </div>
                                            <?php else: ?>
                                            <!-- Odd numbered categories (1, 3, 5...): Image on left -->
                                            <div class="col-md-6 order-md-2 mb-4">
                                                <h2 class="category-title"><?php echo htmlspecialchars($row['title']); ?></h2>
                                                <p class="category-description">
                                                    <?php echo html_entity_decode($row['description']); ?>
                                                </p>
                                                <a href="<?php echo htmlspecialchars($row['button_link']); ?>" onclick="<?php echo htmlspecialchars($row['onclick_function']); ?>" class="explore-btn">
                                                    <?php echo htmlspecialchars($row['button_text']); ?>
                                                </a>
                                            </div>
                                            <div class="col-md-6 order-md-1">
                                                <img src="uploads/<?php echo htmlspecialchars($row['image_filename']); ?>" 
                                                     alt="<?php echo htmlspecialchars($row['title']); ?>" 
                                                     class="category-image">
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
            <?php
                    $counter++; // Moved to the end
                }
            } else {
                echo "<p class='text-center'>No categories found.</p>";
            }
            ?>
            
            <section class="video-section">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="category-contentt">
                                <h2 class="category-title text-center text-white mb-4">Experience Our Brand</h2>
                                <div class="video-container pb-4" style="height: auto;">
                                    <iframe 
                                        width="100%" 
                                        src="https://www.youtube.com/embed/QgobN07g9-A?autoplay=1&mute=1&loop=1&playlist=QgobN07g9-A" 
                                        title="YouTube video player" 
                                        frameborder="0"
                                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture" 
                                        allowfullscreen>
                                    </iframe>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    

    </div>



    

    <!-- Cart Page -->
    <div id="cartPage" class="page">
        <div class="product-detail">
            <div class="container">
                <h2 class="page-title">Your Shopping Cart</h2>
                <div id="cartItems">
                    <!-- Cart items will be dynamically loaded here -->
                </div>
                <div class="text-center mt-4">
                    <button class="cta-button" onclick="checkout()">Proceed to Checkout</button>
                </div>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>