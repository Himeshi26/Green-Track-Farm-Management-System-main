<?php
session_start();

// Create a unique session-based cart ID
if (!isset($_SESSION['cart_id'])) {
    $_SESSION['cart_id'] = uniqid('cart', true);
}
$cart_id = $_SESSION['cart_id'];


// Connect to database
$con = mysqli_connect("localhost", "root", "", "finalgreen");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission for adding to cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $product_name = mysqli_real_escape_string($con, $_POST['product_name'] ?? '');
    $price = floatval($_POST['product_price'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    $image = mysqli_real_escape_string($con, $_POST['product_image'] ?? '');

    if (empty($product_name) || $price <= 0 || $quantity <= 0) {
        die("Error: Invalid product data received");
    }
    $total = $price * $quantity;

    $check_sql = "SELECT * FROM cart WHERE product_id = $product_id AND cart_id = '$cart_id'";
    $check_result = mysqli_query($con, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $update_sql = "UPDATE cart SET 
                      quantity = quantity + $quantity, 
                      total = total + ($price * $quantity) 
                      WHERE product_id = $product_id AND cart_id = '$cart_id'";
        mysqli_query($con, $update_sql);
    } else {
        $insert_sql = "INSERT INTO cart (product_id, product_name, price, quantity, total, image, cart_id) 
                      VALUES ($product_id, '$product_name', $price, $quantity, $total, '$image', '$cart_id')";
        mysqli_query($con, $insert_sql);
    }
    
    header("Location: cart.php");
    exit();
}

// Handle cart actions
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'remove' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        mysqli_query($con, "DELETE FROM cart WHERE id = $id AND cart_id = '$cart_id'");
        header("Location: cart.php");
        exit();
    }

    if ($_GET['action'] == 'update' && isset($_GET['id']) && isset($_GET['quantity'])) {
        $id = intval($_GET['id']);
        $quantity = intval($_GET['quantity']);

        if ($quantity > 0) {
            mysqli_query($con, "UPDATE cart SET quantity = $quantity, total = price * $quantity WHERE id = $id AND cart_id = '$cart_id'");
        } else {
            mysqli_query($con, "DELETE FROM cart WHERE id = $id AND cart_id = '$cart_id'");
        }
        header("Location: cart.php");
        exit();
    }

    if ($_GET['action'] == 'clear') {
        mysqli_query($con, "DELETE FROM cart WHERE cart_id = '$cart_id'");
        header("Location: cart.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Shopping Cart</title>
 <style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 20px;
    }
    .cart-container {
        max-width: 1000px;
        margin: 0 auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    h1 {
        color: #2e7d32;
        text-align: center;
        margin-bottom: 30px;
    }
    .cart-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }
    .cart-table th {
        background-color: #2e7d32;
        color: white;
        padding: 12px;
        text-align: left;
    }
    .cart-table td {
        padding: 15px;
        border-bottom: 1px solid #ddd;
        vertical-align: middle;
    }
    .cart-table tr:hover {
        background-color: #f1f8e9;
    }
    .product-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 5px;
    }
    .quantity-input {
        width: 50px;
        padding: 5px;
        text-align: center;
    }
    .cart-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s;
        text-decoration: none;
    }
    .btn-close {
        background-color: #f44336;
        color: white;
    }
    .btn-checkout {
        background-color: #2e7d32;
        color: white;
    }
    .btn-edit {
        background-color: #ffc107;
        color: black;
    }
    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    .total-row {
        font-weight: bold;
        font-size: 1.2em;
        background-color: #e8f5e9;
    }
    .empty-cart {
        text-align: center;
        padding: 50px;
        color: #757575;
    }
 </style>
</head>
<body>
<div class="cart-container">
    <h1>YOUR CART</h1>

    <?php
    $result = mysqli_query($con, "SELECT * FROM cart WHERE cart_id = '$cart_id'");
    $grand_total = 0;

    if (mysqli_num_rows($result) > 0): ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>PHOTO</th>
                    <th>ITEM</th>
                    <th>UNIT PRICE</th>
                    <th>QUANTITY</th>
                    <th>SUBTOTAL</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    $grand_total += $row['total'];
                ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['image'])): ?>
                                <img src="<?= $row['image'] ?>" class="product-img" alt="<?= htmlspecialchars($row['product_name']) ?>">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['product_name']) ?></td>
                        <td>Rs. <?= number_format($row['price'], 2) ?></td>
                        <td>
                            <form method="GET" action="carts.php">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <input type="number" name="quantity" value="<?= $row['quantity'] ?>" min="1" class="quantity-input" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td>Rs. <?= number_format($row['total'], 2) ?></td>
                        <td>
                            <a href="cart.php?action=remove&id=<?= $row['id'] ?>" 
                               style="color: #f44336; text-decoration: none;"
                               onclick="return confirm('Are you sure you want to remove this item?')">✕ Remove</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <tr class="total-row">
                    <td colspan="4" style="text-align: right;">TOTAL:</td>
                    <td>Rs. <?= number_format($grand_total, 2) ?></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <!-- ✅ Set session total for use in payment.php -->
        <?php $_SESSION['total_payment'] = $grand_total; ?>

        <div class="cart-actions">
            <a href="product.php" class="btn btn-close">Continue Shopping</a>
            <a href="payment.php" class="btn btn-checkout">Proceed To Checkout</a>
            <a href="cart.php?action=clear" class="btn btn-edit" onclick="return confirm('Are you sure you want to clear your cart?')">Clear Cart</a>
        </div>
    <?php else: ?>
        <div class="empty-cart">
            <h2>Your cart is empty</h2>
            <p>Start shopping to add items to your cart</p>
            <a href="product.php" class="btn btn-checkout">Browse Products</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
<?php mysqli_close($con); ?>