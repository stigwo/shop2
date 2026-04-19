<?php 
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spiral Mixers Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">🥖 Spiral Mixers</a>
            <div class="ms-auto">
                <a href="cart.php" class="btn btn-outline-light">🛒 Cart (<?php echo array_sum(getCart()); ?>)</a>
                <?php if(isAdmin()): ?>
                    <a href="admin/" class="btn btn-warning ms-2">⚙️ Admin</a>
                    <a href="admin/logout.php" class="btn btn-danger ms-2">🚪 Logout</a>
                <?php else: ?>
                    <a href="admin/login.php" class="btn btn-light ms-2">🔐 Login</a>
                <?php endif; ?>
                <a href="support.php" class="btn btn-info ms-2">❓ Support</a>
                <a href="contact.php" class="btn btn-secondary ms-2">📧 Contact</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row">
            <?php
            $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
            while($product = $result->fetch_assoc()):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if($product['featured_image']): ?>
                        <img src="images/<?php echo $product['featured_image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height: 250px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-secondary text-white p-5 text-center">No Image</div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($product['short_description'], 0, 100)); ?>...</p>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View Details →</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <footer class="bg-dark text-white text-center py-3 mt-4">
        <small>&copy; 2024 Spiral Mixers Shop. All rights reserved.</small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>