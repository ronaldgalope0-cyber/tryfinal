<?php
// 1. Connect to the database
require 'includes/db.php'; 

// 2. Fetch products from the database
try {
    // Select all columns from the 'products' table
    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error fetching products: " . $e->getMessage());
}

include 'includes/header.php';
?>
<main class="main container">
  <section class="content">
    <h1>Store</h1>
    <p class="lead">Browse our curated selection.</p>
    
    <div class="product-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 25px;">
      <?php if (count($products) > 0): ?>
        <?php foreach($products as $p): ?>
          <div class="product-item" id="product-<?php echo $p['id']; ?>">
            <img 
              src="<?php echo htmlspecialchars($p['image']); ?>" 
              alt="<?php echo htmlspecialchars($p['name']); ?>"
              onerror="this.src='assets/img/pc1.jpg';" >
            
            <h3><?php echo htmlspecialchars($p['name']); ?></h3>
            
            <p class="muted"><?php echo htmlspecialchars($p['brand']); ?></p>
            
            <p class="price">₱<?php echo number_format($p['price'], 2); ?></p>
            
            <div class="card-actions">
              <button 
                class="add-cart btn btn-primary" 
                data-id="<?php echo $p['id']; ?>" 
                data-title="<?php echo htmlspecialchars($p['name']); ?>" 
                data-price="<?php echo $p['price']; ?>">
                Add to Cart
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No products found in the database.</p>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>