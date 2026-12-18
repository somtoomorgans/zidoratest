<?php include 'header.php'; ?>
<br><br><br>
    <div class="container mt-4">
        <h1 class="text-center mb-4">Our Products</h1>
        
        <div class="row">
            <!-- Filters Section -->
            <div class="col-md-3">
                <div class="filter-section">
                    <h4>Filters</h4>
                    
                    <!-- Category Filter -->
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" id="categoryFilter" onchange="filterProducts()">
                            <option value="">All Categories</option>
                            <?php
                            $cat_query = "SELECT * FROM categories WHERE parent_id IS NULL";
                            $cat_result = mysqli_query($conn, $cat_query);
                            while($cat = mysqli_fetch_assoc($cat_result)) {
                                echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                                
                                // Subcategories
                                $sub_query = "SELECT * FROM sub_categories WHERE category_id = {$cat['id']}";
                                $sub_result = mysqli_query($conn, $sub_query);
                                while($sub = mysqli_fetch_assoc($sub_result)) {
                                    echo "<option value='{$cat['id']}'>-- {$sub['name']}</option>";
                                }
                            }
                            ?>
                        </select>
                        <select class="form-select" id="sub_categoryFilter" onchange="filterProducts()" style="display: none;">
                            <option value="">All Categories</option>
                            
                        </select>
                    </div>
                    
                    <!-- Price Filter -->
                    <div class="mb-3">
                        <label class="form-label">Price Range</label>
                        <select class="form-select" id="priceFilter" onchange="filterProducts()">
                            <option value="">All Prices</option>
                            <option value="0-50">$0 - $50</option>
                            <option value="50-100">$50 - $100</option>
                            <option value="100-200">$100 - $200</option>
                            <option value="200-500">$200 - $500</option>
                            <option value="500-1000">$500 - $1000</option>
                            <option value="1000-9999">$1000+</option>
                        </select>
                    </div>
                    
                    <!-- Color Filter -->
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <select class="form-select" id="colorFilter" onchange="filterProducts()">
                            <option value="">All Colors</option>
                            <?php
                            $color_query = "SELECT DISTINCT color FROM products WHERE color IS NOT NULL";
                            $color_result = mysqli_query($conn, $color_query);
                            while($color = mysqli_fetch_assoc($color_result)) {
                                echo "<option value='{$color['color']}'>{$color['color']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <button class="btn btn-outline-secondary w-100" onclick="clearFilters()">Clear Filters</button>
                </div>
            </div>
            
            <!-- Products Section -->
            <div class="col-md-9">
                <div class="row" id="productsContainer">
                    <?php
                    // Get filter values
                    $category_id = isset($_GET['category']) ? $_GET['category'] : '';
                    $price_range = isset($_GET['price']) ? $_GET['price'] : '';
                    $color = isset($_GET['color']) ? $_GET['color'] : '';
                    
                    // Build query
                    $query = "SELECT p.*, c.name as category_name, 
                             (SELECT image_url FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
                             FROM products p 
                             LEFT JOIN categories c ON p.category_id = c.id 
                             WHERE 1=1";
                    
                    if (!empty($category_id)) {
                        $query .= " AND p.category_id = '$category_id'";
                    }
                    
                    if (!empty($color)) {
                        $query .= " AND p.color = '$color'";
                    }
                    
                    if (!empty($price_range)) {
                        list($min_price, $max_price) = explode('-', $price_range);
                        $query .= " AND p.price BETWEEN $min_price AND $max_price";
                    }
                    
                    $result = mysqli_query($conn, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while($product = mysqli_fetch_assoc($result)) {
                            echo "
                            <div class='col-md-4'>
                                <div class='card product-card'>
                                    <img src='{$product['primary_image']}' class='card-img-top' alt='{$product['name']}' style='height: 250px; object-fit: cover;'>
                                    <div class='card-body'>
                                        <span class='category-badge'>{$product['category_name']}</span>
                                        <h5 class='card-title mt-2'>{$product['name']}</h5>
                                        <p class='card-text'>\${$product['price']}</p>
                                        <p class='card-text'><small class='text-muted'>Color: {$product['color']}</small></p>
                                        <a href='details?id={$product['id']}' class='btn btn-primary w-100'>View Details</a>
                                    </div>
                                </div>
                            </div>";
                        }
                    } else {
                        echo "<div class='col-12'><p class='text-center'>No products found.</p></div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterProducts() {
            const category = document.getElementById('categoryFilter').value;
            const sub_category = document.getElementById('sub_categoryFilter').value;
            const price = document.getElementById('priceFilter').value;
            const color = document.getElementById('colorFilter').value;
            
            const params = new URLSearchParams();
            if (category) params.append('category', category);
            if (sub_category) params.append('sub_category', sub_category);
            if (price) params.append('price', price);
            if (color) params.append('color', color);
            
            window.location.href = 'products.php?' + params.toString();
        }
        
        function clearFilters() {
            window.location.href = 'products.php';
        }
        
        // Set current filter values
        const urlParams = new URLSearchParams(window.location.search);
        document.getElementById('categoryFilter').value = urlParams.get('category') || '';
        document.getElementById('priceFilter').value = urlParams.get('price') || '';
        document.getElementById('colorFilter').value = urlParams.get('color') || '';
    </script>
<?php include 'footer.php'; ?>