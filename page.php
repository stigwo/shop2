<?php 
require_once 'functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = $conn->prepare("SELECT * FROM pages WHERE slug = ? AND is_published = 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$page = $stmt->get_result()->fetch_assoc();

if(!$page) {
    header("HTTP/1.0 404 Not Found");
    die("<div class='container mt-5'><h1>404 - Page Not Found</h1><a href='index.php'>Go back to shop</a></div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page['meta_description']); ?>">
    <title><?php echo htmlspecialchars($page['title']); ?> - Spiral Mixers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">🥖 Spiral Mixers</a>
            <div class="ms-auto">
                <a href="cart.php" class="btn btn-outline-light">🛒 Cart</a>
                <a href="support.php" class="btn btn-info ms-2">❓ Support</a>
                <a href="contact.php" class="btn btn-secondary ms-2">📧 Contact</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-body">
                        <h1><?php echo htmlspecialchars($page['title']); ?></h1>
                        <hr>
                        <div class="content">
                            <?php echo $page['content']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="bg-dark text-white text-center py-3 mt-4">
        <small>&copy; 2024 Spiral Mixers Shop. All rights reserved.</small>
    </footer>
</body>
</html>