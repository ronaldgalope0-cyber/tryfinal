<?php
require 'includes/db.php';
session_start();

// SECURITY CHECK: Admin
if (!isset($_SESSION['user']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$message = '';

// --- Handle Adding Products ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $brand = trim($_POST['brand']);
    $image = trim($_POST['image']);
    $desc = trim($_POST['description']);

    if ($name && $price) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, price, brand, image, description) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $price, $brand, $image, $desc]);
            $message = "✅ Product added successfully!";
        } catch (PDOException $e) { $message = "❌ Error: " . $e->getMessage(); }
    }
}

// --- Handle Deleting ---
if (isset($_POST['delete_product'])) {
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$_POST['product_id']]);
    $message = "🗑️ Product deleted.";
}
if (isset($_POST['delete_message'])) {
    $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$_POST['message_id']]);
    $message = "🗑️ Message deleted.";
}

// Fetch All Data
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
$orders = $pdo->query("SELECT orders.*, users.username FROM orders JOIN users ON orders.user_id = users.id ORDER BY order_date DESC")->fetchAll();

include 'includes/header.php';
?>

<main class="main container">
  <section class="content">
    <h1>Admin Panel</h1>
    <p>Logged in as: <strong><?= htmlspecialchars($_SESSION['user']); ?></strong></p>
    
    <?php if($message): ?>
        <div class="notice" style="background: #f0fdf4; color: #166534; padding: 10px; margin-bottom: 20px; border-radius: 6px;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- TABS -->
    <div style="margin-bottom: 20px;">
        <button onclick="showTab('products')" class="btn btn-outline">Products</button>
        <button onclick="showTab('orders')" class="btn btn-outline">Orders</button>
        <button onclick="showTab('messages')" class="btn btn-outline">Messages</button>
        <button onclick="showTab('users')" class="btn btn-outline">Users</button>
    </div>

    <!-- PRODUCTS TAB -->
    <div id="tab-products">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
            <div>
                <h2>Add Product</h2>
                <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 30px;">
                    <form method="post" style="display: grid; gap: 10px;">
                        <input type="text" name="name" placeholder="Product Name" required style="padding: 8px; border: 1px solid #ccc;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <input type="number" name="price" placeholder="Price" step="0.01" required style="padding: 8px; border: 1px solid #ccc;">
                            <input type="text" name="brand" placeholder="Brand" style="padding: 8px; border: 1px solid #ccc;">
                        </div>
                        <input type="text" name="image" value="assets/img/pc1.jpg" style="padding: 8px; border: 1px solid #ccc;">
                        <textarea name="description" placeholder="Description" rows="2" style="padding: 8px; border: 1px solid #ccc;"></textarea>
                        <button type="submit" name="add_product" class="btn btn-primary">+ Add</button>
                    </form>
                </div>
                <h3>Inventory</h3>
                <table style="width: 100%; border-collapse: collapse; background:white;">
                    <tr style="background: #f8fafc; text-align: left;"><th style="padding:10px;">Name</th><th>Price</th><th>Action</th></tr>
                    <?php foreach($products as $p): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding:10px;"><?= htmlspecialchars($p['name']) ?></td>
                        <td>₱<?= number_format($p['price']) ?></td>
                        <td>
                            <form method="post" onsubmit="return confirm('Delete?');" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                <button type="submit" name="delete_product" style="color:red; border:none; background:none; cursor:pointer;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>

    <!-- ORDERS TAB -->
    <div id="tab-orders" style="display:none;">
        <h2>Customer Orders</h2>
        <table style="width: 100%; border-collapse: collapse; background:white; margin-top:20px;">
            <tr style="background: #f8fafc; text-align: left;">
                <th style="padding:10px;">Order ID</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Date</th>
            </tr>
            <?php foreach($orders as $o): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding:10px;">#<?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['username']) ?></td>
                <td style="font-size: 0.9em; color: #555;">
                    <?php 
                        $cartItems = json_decode($o['items'], true);
                        if($cartItems) {
                            foreach($cartItems as $item) {
                                echo "• " . htmlspecialchars($item['title']) . " (x" . $item['qty'] . ")<br>";
                            }
                        } else {
                            echo "Invalid data";
                        }
                    ?>
                </td>
                <td style="font-weight:bold;">₱<?= number_format($o['total_price']) ?></td>
                <td><?= $o['order_date'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- MESSAGES TAB -->
    <div id="tab-messages" style="display:none;">
        <h2>Messages</h2>
        <table style="width: 100%; border-collapse: collapse; background:white;">
            <tr style="background: #f8fafc; text-align: left;"><th style="padding:10px;">From</th><th>Message</th><th>Action</th></tr>
            <?php foreach($messages as $m): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding:10px;">
                    <strong><?= htmlspecialchars($m['name']) ?></strong><br>
                    <small><?= htmlspecialchars($m['email']) ?></small>
                </td>
                <td style="padding:10px;"><?= htmlspecialchars($m['message']) ?></td>
                <td>
                    <form method="post" onsubmit="return confirm('Delete?');">
                        <input type="hidden" name="message_id" value="<?= $m['id'] ?>">
                        <button type="submit" name="delete_message" style="color:red; border:none; background:none; cursor:pointer;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- USERS TAB -->
    <div id="tab-users" style="display:none;">
        <h2>Registered Users</h2>
        <ul style="background: #fff; padding: 15px; border-radius: 8px; list-style: none;">
            <?php foreach($users as $u): ?>
            <li style="padding: 10px; border-bottom: 1px solid #eee;">
                <strong><?= htmlspecialchars($u['username']) ?></strong> 
                <span style="background:#eee; padding:2px 6px; border-radius:4px; font-size:0.8em;"><?= htmlspecialchars($u['role']) ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

  </section>
</main>

<script>
function showTab(tabName) {
    // Hide all
    ['products', 'orders', 'messages', 'users'].forEach(t => document.getElementById('tab-'+t).style.display = 'none');
    // Show selected
    document.getElementById('tab-' + tabName).style.display = 'block';
}
</script>

<?php include 'includes/footer.php'; ?>