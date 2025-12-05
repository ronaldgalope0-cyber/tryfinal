<?php include 'includes/header.php'; ?>
<main class="main">
  
  <!-- Hero Section -->
  <section class="hero">
    <div class="container hero-inner">
      <div class="hero-text">
        <span style="color: var(--primary); font-weight: 700; letter-spacing: 1px; font-size: 0.9rem; text-transform: uppercase;">Premium Gaming Gear</span>
        <h1>Level Up Your Setup Today</h1>
        <p>High-performance desktops, laptops, and accessories curated for gamers and creators. Experience speed like never before.</p>
        <div style="display: flex; gap: 15px;">
            <a class="btn btn-primary" href="store.php">Shop Products</a>
            <a class="btn btn-outline" style="color: var(--text-main); border-color: var(--border);" href="contact.php">Contact Us</a>
        </div>
      </div>
      <div class="hero-image">
        
        <img src="assets/img/hero." alt="Gaming Setup" onerror="this.src='assets/img/pc1.jpg'">
      </div>
    </div>
  </section>

  <!-- Featured Section -->
  <section class="featured container">
    <div style="display: flex; justify-content: space-between; align-items: end; margin-bottom: 30px;">
        <h2>Featured Products</h2>
        <a href="store.php" style="color: var(--primary); font-weight: 700;">View All &rarr;</a>
    </div>
    
    <div class="product-container">
      <a class="product-item" href="store.php#product-0" style="text-decoration: none; color: inherit;">
        <img src="assets/img/pc1.jpg" alt="Gaming PC">
        <h3>Gaming PC Ultra</h3>
        <p class="muted">RTX 3060, 16GB RAM</p>
        <p class="price">₱50,000</p>
      </a>

      <a class="product-item" href="store.php#product-1" style="text-decoration: none; color: inherit;">
        <img src="assets/img/pc2.jpg" alt="Laptop">
        <h3>Pro Laptop 15</h3>
        <p class="muted">Lightweight & Powerful</p>
        <p class="price">₱35,000</p>
      </a>

      <a class="product-item" href="store.php#product-2" style="text-decoration: none; color: inherit;">
        <img src="assets/img/pc3.jpg" alt="Accessories">
        <h3>Mech Keyboard</h3>
        <p class="muted">RGB, Blue Switches</p>
        <p class="price">₱1,200</p>
      </a>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>