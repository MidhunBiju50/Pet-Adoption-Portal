<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pet_adoption_portal";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Is user logged in?
$is_logged_in = isset($_SESSION['user_id']);

// Init session cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart (require login)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!$is_logged_in) {
        $_SESSION['redirect_after_login'] = 'pet_menu.php';
        header("Location: login.php");
        exit();
    }

    $item_id = (int)($_POST['item_id'] ?? 0);
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    if ($item_id > 0) {
        $stmt = $conn->prepare("SELECT id, food_name, description, pet_type, category, price, image_url FROM pet_foods WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $item_id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($item = $res->fetch_assoc()) {
                if (isset($_SESSION['cart'][$item_id])) {
                    $_SESSION['cart'][$item_id]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$item_id] = [
                        'name'     => $item['food_name'],
                        'price'    => (float)$item['price'],
                        'quantity' => $quantity,
                        'category' => $item['category']
                    ];
                }
            }
            $stmt->close();
        }
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['quantity']) && is_array($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $id => $qty) {
            $id  = (int)$id;
            $qty = (int)$qty;
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } elseif (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] = $qty;
            }
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle remove item
if (isset($_GET['remove'])) {
    $rid = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$rid])) {
        unset($_SESSION['cart'][$rid]);
    }
    header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
    exit();
}

// Fetch all pet food items
$sql = "SELECT id, food_name, description, pet_type, category, price, image_url 
        FROM pet_foods ORDER BY pet_type, food_name";
$result = $conn->query($sql);

// cart quantity for display
$cart_qty = !empty($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetGrub - Pet Food Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .cart-count { position: absolute; top: -5px; right: -5px; background: #ff4444; color: white; border-radius: 50%; padding: 2px 6px; font-size: 12px; }
        .navbar-dark { background-color: #343a40 !important; }
        .footer { background-color: #343a40; color: white; padding: 1rem 0; margin-top: 2rem; }
        td img { border-radius: 8px; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.html">PetGrub</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto d-flex align-items-center gap-2" id="userSection">
                    <?php if ($is_logged_in): ?>
                        <a href="profile.php" class="btn btn-outline-light me-2">
                            <i class="fas fa-user me-1"></i>My Profile
                        </a>
                        <a href="logout.php" class="btn btn-outline-light me-2">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                        <button class="btn btn-outline-light position-relative"
                                data-bs-toggle="modal" data-bs-target="#cartModal">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if ($cart_qty > 0): ?>
                                <span class="cart-count"><?= $cart_qty ?></span>
                            <?php endif; ?>
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light me-2">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                        <a href="register.php" class="btn btn-primary me-2">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                        <button class="btn btn-outline-light position-relative" data-bs-toggle="modal" data-bs-target="#loginRequiredModal">
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Pet Food Table -->
    <div class="container my-5">
        <h2 class="text-center mb-3">🐾 Explore Our Pet Food Collection</h2>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php while ($item = $result->fetch_assoc()): 
                    $img = $item['image_url'] ?: 
                        ('https://via.placeholder.com/300x200/f8f9fa/6c757d?text=' . urlencode($item['food_name']));
                ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars($img) ?>" class="card-img-top" alt="<?= htmlspecialchars($item['food_name']) ?>" style="height:200px;object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($item['food_name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($item['description']) ?></p>
                            <span class="badge bg-info"><?= htmlspecialchars($item['pet_type']) ?></span>
                            <span class="badge bg-secondary"><?= htmlspecialchars($item['category']) ?></span>
                            <div class="mt-2 text-success fw-bold">₹<?= number_format((float)$item['price'], 2) ?></div>
                        </div>
                        <div class="card-footer bg-white">
                            <form method="POST" class="d-flex align-items-center">
                                <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                                <input type="number" name="quantity" value="1" min="1" class="form-control me-2" style="width:70px;">
                                <?php if ($is_logged_in): ?>
                                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm">
                                        <i class="fas fa-cart-plus me-1"></i> Add
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#loginRequiredModal">
                                        <i class="fas fa-cart-plus me-1"></i> Add
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-bone fa-3x text-muted mb-3"></i>
                <h3 class="text-muted">No pet food available</h3>
                <p class="text-muted">Please check back later for our nutritious pet products!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Your Cart</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?php if (empty($_SESSION['cart'])): ?>
                            <p>Your cart is empty</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $total = 0.0;
                                        foreach ($_SESSION['cart'] as $id => $ci):
                                            $itemTotal = $ci['price'] * $ci['quantity'];
                                            $total += $itemTotal;
                                        ?>
                                            <tr>
                                                <td><?= htmlspecialchars($ci['name']) ?></td>
                                                <td>₹<?= number_format($ci['price'], 2) ?></td>
                                                <td>
                                                    <input type="number" name="quantity[<?= (int)$id ?>]" value="<?= (int)$ci['quantity'] ?>" min="1" class="form-control">
                                                </td>
                                                <td>₹<?= number_format($itemTotal, 2) ?></td>
                                                <td><a href="?remove=<?= (int)$id ?>" class="btn btn-sm btn-danger">×</a></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">Total:</th>
                                            <th>₹<?= number_format($total, 2) ?></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Continue Shopping</button>
                        <?php if (!empty($_SESSION['cart'])): ?>
                            <button type="submit" name="update_cart" class="btn btn-primary">Update Cart</button>
                            <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Login Required Modal -->
    <div class="modal fade" id="loginRequiredModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Login Required</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>You need to be logged in to use the cart.</p>
                </div>
                <div class="modal-footer">
                    <a href="login.php" class="btn btn-primary">Go to Login</a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer text-center">
        <div class="container">
            <p>&copy; 2025 PetGrub. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
