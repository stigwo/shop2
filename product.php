
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'functions.php';

// Handle add to cart - MUST be before any output
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $variant_id = isset($_POST['variant_id']) ? (int)$_POST['variant_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if($variant_id > 0 && $quantity > 0) {
        addToCart($variant_id, $quantity);
    }
    
    // Redirect to cart page
    header("Location: cart.php");
    exit;
}

$product_id = $_GET['id'] ?? 0;

if (!$product_id) {
    die("No product ID provided.");
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if(!$product) {
    die("Product not found.");
}

// Get variants - with error checking
$variants = $conn->query("SELECT * FROM product_variants WHERE product_id = $product_id");
if (!$variants) {
    die("SQL Error on variants: " . $conn->error);
}

// Get images - with error checking
$images = $conn->query("SELECT * FROM product_images WHERE product_id = $product_id ORDER BY sort_order");
if (!$images) {
    // If images table doesn't exist, just set empty result
    $images = false;
}

// Handle add to cart
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    addToCart($_POST['variant_id'], $_POST['quantity']);
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($product['name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <a href="index.php" class="btn btn-secondary mb-3">← Back to Shop</a>
        <div class="row">
            <div class="col-md-6">
                <?php if($images && $images->num_rows > 0): ?>
                    <div id="productCarousel" class="carousel slide">
                        <div class="carousel-inner">
                            <?php $first = true; while($img = $images->fetch_assoc()): ?>
                            <div class="carousel-item <?php echo $first ? 'active' : ''; ?>">
                                <img src="images/<?php echo $img['image_path']; ?>" class="d-block w-100" style="height: 400px; object-fit: contain;">
                            </div>
                            <?php $first = false; endwhile; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
                        </button>
                    </div>
                <?php else: ?>
                    <div class="bg-light p-5 text-center">No images available</div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="lead"><?php echo htmlspecialchars($product['short_description']); ?></p>
                <hr>
                <h4>Technical Specifications</h4>
                <div class="mb-3"><?php echo $product['technical_specs']; ?></div>
                <h4>Detailed Description</h4>
                <div class="mb-3"><?php echo $product['detailed_description']; ?></div>
                <hr>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Model:</label>
                        <select name="variant_id" class="form-select" required>
                            <?php if($variants && $variants->num_rows > 0): ?>
                                <?php while($var = $variants->fetch_assoc()): ?>
                                <option value="<?php echo $var['id']; ?>">
                                    <?php echo $var['variant_name']; ?> - $<?php echo number_format($var['price'], 2); ?>
                                    (Stock: <?php echo $var['stock']; ?>)
                                </option>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <option value="">No variants available</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Quantity:</label>
                        <input type="number" name="quantity" value="1" min="1" class="form-control" style="width: 100px;">
                    </div>
                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>