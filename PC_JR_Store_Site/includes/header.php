<?php
if(!session_id()) session_start();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PC J&R Store</title>
  
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar">
    <div class="nav-inner container">
      <div class="brand">
       
        <a href="index.php" class="brand-link">
            <img src="assets/img/logo.png" alt="PC Store" class="logo-img" onerror="this.style.display='none'">
            <span class="brand-name">PC J&R Store</span>
        </a>
      </div>
      
      
      <button class="mobile-toggle" aria-label="Toggle navigation">
        <span></span><span></span><span></span>
      </button>

      <div class="nav-menu">
        <ul class="nav-links">
            <li><a href="index.php" class="<?= $current === 'index.php' ? 'active' : '';?>">Home</a></li>
            <li><a href="store.php" class="<?= $current === 'store.php' ? 'active' : '';?>">Store</a></li>
            <li><a href="contact.php" class="<?= $current === 'contact.php' ? 'active' : '';?>">Contact</a></li>
        </ul>
        
        <div class="nav-actions">
            <a href="cart.php" class="cart-link <?= $current === 'cart.php' ? 'active-cart' : '';?>">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span id="cart-count">0</span>
            </a>

            <?php if(isset($_SESSION['user'])): ?>
                <div class="user-menu">
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin.php" class="nav-btn btn-warning">Admin</a>
                    <?php endif; ?>
                    <span class="user-greeting">Hi, <?= htmlspecialchars($_SESSION['user']); ?></span>
                    <a href="logout.php" class="nav-btn btn-outline">Logout</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-btn btn-primary">Login</a>
            <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>