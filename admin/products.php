<?php 
require_once '../functions.php';
if(!isAdmin()) { header("Location: login.php"); exit; }

// Handle product deletion
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM products WHERE id = $id");
    header("Location: products.php");
    exit;
}

// Handle variant deletion
if(isset($_GET['delete_variant'])) {
    $id = (int)$_GET['delete_variant'];
    $conn->query("DELETE FROM product_variants WHERE id = $id");
    header("Location: products.php");
    exit;
}

// Handle image deletion
if(isset($_GET['delete_image'])) {
    $id = (int)$_GET['delete_image'];
    $conn->query("DELETE FROM product_images WHERE id = $id");
    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">📦 Product Management</span>
            <div>
                <a href="index.php" class="btn btn-outline-light">← Back to Admin</a>
                <a href="../index.php" class="btn btn-outline-info">View Shop</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">➕ Add New Product</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="save_product.php" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Product Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Detailed Description</label>
                                <textarea name="detailed_description" class="form-control summernote" rows="4"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Technical Specifications (HTML allowed)</label>
                                <textarea name="technical_specs" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Featured Image</label>
                                <input type="file" name="featured_image" class="form-control" accept="image/*">
                            </div>
                            <button type="submit" class="btn btn-success w-100">Save Product</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📋 All Products</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $products = $conn->query("SELECT * FROM products ORDER BY id DESC");
                        while($product = $products->fetch_assoc()):
                        ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <?php if($product['featured_image']): ?>
                                            <img src="../images/<?php echo $product['featured_image']; ?>" class="img-fluid rounded" style="max-height: 100px;">
                                        <?php else: ?>
                                            <div class="bg-secondary text-white p-3 text-center rounded">No Image</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-9">
                                        <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                                        <p class="text-muted small"><?php echo substr(htmlspecialchars($product['short_description']), 0, 100); ?></p>
                                        <div class="btn-group">
                                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                            <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product? This will also delete all variants and images.')">🗑️ Delete</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $('.summernote').summernote({
            height: 150,
            toolbar: [
                ['style', ['bold', 'italic', 'underline']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['codeview']]
            ]
        });
    </script>
</body>
</html>