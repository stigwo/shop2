<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'functions.php';

// Debug: Check if cart exists
echo "<!-- Debug: Cart contents: " . print_r(getCart(), true) . " -->";

// Handle update cart
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if(isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach($_POST['quantities'] as $variant_id => $qty) {
            $qty = (int)$qty;
            if($qty <= 0) {
                removeFromCart($variant_id);
            } else {
                $_SESSION['cart'][$variant_id] = $qty;
            }
        }
    }
    header("Location: cart.php");
    exit;
}

// Handle remove item
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    if(isset($_POST['variant_id'])) {
        removeFromCart($_POST['variant_id']);
        header("Location: cart.php");
        exit;
    }
}

// Get cart items with error handling
$cart_items = [];
$total = 0;

foreach(getCart() as $variant_id => $qty) {
    $stmt = $conn->prepare("SELECT pv.*, pr.name as product_name FROM product_variants pv 
                            JOIN products pr ON pv.product_id = pr.id 
                            WHERE pv.id = ?");
    if(!$stmt) {
        die("SQL Prepare Error: " . $conn->error);
    }
    
    $stmt->bind_param("i", $variant_id);
    if(!$stmt->execute()) {
        die("SQL Execute Error: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    
    if($item) {
        $subtotal = $item['price'] * $qty;
        $total += $subtotal;
        $cart_items[] = [
            'variant_id' => $variant_id,
            'product_name' => $item['product_name'],
            'variant_name' => $item['variant_name'],
            'price' => $item['price'],
            'quantity' => $qty,
            'subtotal' => $subtotal
        ];
    } else {
        // Remove invalid variant from cart
        removeFromCart($variant_id);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Shopping Cart</h1>
        <a href="index.php" class="btn btn-secondary mb-3">← Continue Shopping</a>
        
        <?php if(empty($cart_items)): ?>
            <div class="alert alert-info">Your cart is empty.</div>
        <?php else: ?>
            <form method="POST" id="cartForm">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Variant</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td><?php echo htmlspecialchars($item['variant_name']); ?></td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <input type="number" 
                                       name="quantities[<?php echo $item['variant_id']; ?>]" 
                                       value="<?php echo $item['quantity']; ?>" 
                                       min="0" 
                                       class="form-control" 
                                       style="width: 80px;">
                            </td>
                            <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                            <td>
                                <button type="submit" 
                                        name="remove_item" 
                                        value="1" 
                                        class="btn btn-sm btn-danger"
                                        onclick="this.form.variant_id.value=<?php echo $item['variant_id']; ?>">
                                    Remove
                                </button>
                                <input type="hidden" name="variant_id" value="">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr class="fw-bold">
                            <th colspan="4" class="text-end">Total:</th>
                            <th>$<?php echo number_format($total, 2); ?></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
                <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
            </form>
        <?php endif; ?>
    </div>
    
    <script>
        // Fix for remove button
        document.querySelectorAll('button[name="remove_item"]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                var hiddenInput = this.nextElementSibling;
                hiddenInput.value = this.closest('tr').querySelector('input[name^="quantities"]').name.match(/\d+/)[0];
            });
        });
    </script>
</body>
</html>
