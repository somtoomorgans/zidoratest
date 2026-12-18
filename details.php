<?php include 'header.php'; 

$product_id = $_GET['id'] ?? 1;

// Get product details
$product_query = "SELECT p.*, c.name as category_name 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 WHERE p.id = '$product_id'";
$product_result = mysqli_query($conn, $product_query);
$product = mysqli_fetch_assoc($product_result);

// Get product images
$images_query = "SELECT * FROM product_images WHERE product_id = '$product_id'";
$images_result = mysqli_query($conn, $images_query);
$images = [];
while($image = mysqli_fetch_assoc($images_result)) {
    $images[] = $image;
}

// Get related products
$related_query = "SELECT p.*, 
                 (SELECT image_url FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
                 FROM products p 
                 WHERE p.category_id = '{$product['category_id']}' AND p.id != '$product_id' 
                 LIMIT 4";
$related_result = mysqli_query($conn, $related_query);
?>

     <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_id']; ?>"><?php echo $product['category_name']; ?></a></li>
                <li class="breadcrumb-item active"><?php echo $product['name']; ?></li>
            </ol>
        </nav>
        
        <div class="row">
            <!-- Product Images -->
            <div class="col-md-6">
                <img id="mainImage" src="<?php echo $images[0]['image_url']; ?>" alt="<?php echo $product['name']; ?>" class="product-image" style="height: 400px; object-fit: cover;">
                
                <div class="d-flex mt-3">
                    <?php foreach($images as $index => $image): ?>
                        <img src="<?php echo $image['image_url']; ?>" 
                             alt="Thumbnail <?php echo $index + 1; ?>" 
                             class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>"
                             onclick="changeImage('<?php echo $image['image_url']; ?>', this)">
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-md-6">
                <h1><?php echo $product['name']; ?></h1>
                <span class="badge bg-primary"><?php echo $product['category_name']; ?></span>
                <h2 class="text-primary mt-3">$<?php echo $product['price']; ?></h2>
                
                <div class="mt-4">
                    <h5>Description</h5>
                    <p><?php echo $product['description']; ?></p>
                </div>
                
                <div class="mt-4">
                    <strong>Color:</strong> <?php echo $product['color']; ?>
                </div>
                
                <div class="mt-4">
                    <label class="form-label"><strong>Quantity:</strong></label>
                    <div class="quantity-selector d-flex align-items-center" style="max-width: 150px;">
                        <button class="btn btn-outline-secondary" onclick="changeQuantity(-1)">-</button>
                        <input type="number" id="quantity" class="form-control text-center mx-2" value="1" min="1" readonly>
                        <button class="btn btn-outline-secondary" onclick="changeQuantity(1)">+</button>
                    </div>
                </div>
                
                <button class="btn btn-primary btn-lg mt-4" onclick="addToCart(<?php echo $product['id']; ?>)">
                    Add to Cart - $<?php echo $product['price']; ?>
                </button>
            </div>
        </div>
        
        <!-- Related Products -->
        <?php if(mysqli_num_rows($related_result) > 0): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3>Related Products</h3>
                <div class="row">
                    <?php while($related = mysqli_fetch_assoc($related_result)): ?>
                    <div class="col-md-3">
                        <div class="card related-product">
                            <img src="<?php echo $related['primary_image']; ?>" class="card-img-top" alt="<?php echo $related['name']; ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $related['name']; ?></h5>
                                <p class="card-text">$<?php echo $related['price']; ?></p>
                                <a href="details.php?id=<?php echo $related['id']; ?>" class="btn btn-outline-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        function changeImage(imageUrl, element) {
            document.getElementById('mainImage').src = imageUrl;
            // Remove active class from all thumbnails
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            // Add active class to clicked thumbnail
            element.classList.add('active');
        }
        
        function changeQuantity(amount) {
            const quantityInput = document.getElementById('quantity');
            let currentQuantity = parseInt(quantityInput.value);
            let newQuantity = currentQuantity + amount;
            
            if (newQuantity >= 1) {
                quantityInput.value = newQuantity;
            }
        }
        
        function addToCart(productId) {
            const quantity = document.getElementById('quantity').value;
            alert(`Added ${quantity} item(s) to cart! Product ID: ${productId}`);
            // Here you would typically send this to your cart system
        }
    </script>
<?php include 'footer.php'; ?>