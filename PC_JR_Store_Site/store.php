<?php
require 'includes/db.php'; 


try {
    
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
    $error = "Error loading products.";
}

include 'includes/header.php';
?>
<main class="main container">
  <section class="content">
    <h1>Store</h1>
    <p class="lead">Browse our latest PC builds and accessories.</p>
    
    <!-- Display error if DB fails -->
    <?php if(isset($error)): ?>
        <p class="notice" style="color: red;"><?= $error ?></p>
    <?php endif; ?>

    <div class="product-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 25px; margin-top: 30px;">
      
      <?php if (count($products) > 0): ?>
        <?php foreach($products as $p): ?>
          <div class="product-item" id="product-<?php echo $p['id']; ?>" style="background: #fff; border: 1px solid #e2e8f0; padding: 15px; border-radius: 12px; transition: transform 0.2s; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            
            <!-- Product Image with Fallback -->
            <img 
              src="<?php echo htmlspecialchars($p['image']); ?>" 
              alt="<?php echo htmlspecialchars($p['name']); ?>"
              style="width: 100%; height: 200px; object-fit: contain; margin-bottom: 15px; background: #f8fafc; border-radius: 8px;"
              onerror="this.src='assets/img/pc1.jpg';" 
            >
            
            <!-- Product Details -->
            <h3 style="font-size: 1.1rem; margin-bottom: 5px; color: #0f1724;"><?php echo htmlspecialchars($p['name']); ?></h3>
            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 15px;"><?php echo htmlspecialchars($p['brand']); ?></p>
            
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 15px;">
                <span class="price" style="color: #0ea5a4; font-weight: bold; font-size: 1.2rem;">
                    ₱<?php echo number_format($p['price']); ?>
                </span>
                
                <!-- 'Add to Cart' Button -->
                <button 
                  class="add-cart btn btn-primary" 
                  data-id="<?php echo $p['id']; ?>" 
                  data-title="<?php echo htmlspecialchars($p['name']); ?>" 
                  data-price="<?php echo $p['price']; ?>"
                  style="padding: 8px 16px; font-size: 0.9rem;">
                  Add to Cart
                </button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 40px;">
            <p style="font-size: 1.2rem; color: #64748b;">No products found in the database.</p>
            <p>Go to the <a href="admin.php">Admin Panel</a> to add some!</p>
        </div>
      <?php endif; ?>

    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>