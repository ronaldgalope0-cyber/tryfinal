<?php
require 'includes/db.php';
session_start();

if(isset($_SESSION['user'])){
    header('Location: index.php');
    exit;
}

$notice = '';
$success = false;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // 1. Get all inputs
    $username  = trim($_POST['username'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname  = trim($_POST['lastname'] ?? '');
    $password  = $_POST['password'] ?? '';

    // 2. Validate inputs
    if($username === '' || $email === '' || $firstname === '' || $lastname === '' || $password === '') {
        $notice = 'All fields are required.';
    } elseif(strlen($password) < 4) {
        $notice = 'Password must be at least 4 characters.';
    } else {
        // 3. Check if username OR email already exists
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if($stmt->fetch()){
            $notice = 'Username or Email is already taken.';
        } else {
            // 4. Create user with new fields
            $hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Updated SQL to include email, firstname, lastname
            $sql = 'INSERT INTO users (username, email, firstname, lastname, password_hash) VALUES (?, ?, ?, ?, ?)';
            $stmt = $pdo->prepare($sql);
            
            if($stmt->execute([$username, $email, $firstname, $lastname, $hash])){
                $success = true;
                $notice = 'Account created successfully! <a href="login.php">Login Now</a>';
            } else {
                $notice = 'Something went wrong. Please try again.';
            }
        }
    }
}

include 'includes/header.php';
?>
<main class="main container">
  <section class="content" style="max-width: 500px; margin: 50px auto;">
    <h1 style="text-align: center;">Create Account</h1>
    
    <?php if($notice): ?>
        <p class="notice" style="<?= $success ? 'background:#dcfce7; color:#15803d;' : 'background:#fee2e2; color:#b91c1c;' ?>">
            <?= $notice ?>
        </p>
    <?php endif; ?>
    
    <?php if(!$success): ?>
    <form method="post" style="display: grid; gap: 15px; background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0;">
      
      <!-- Username -->
      <div>
        <label>Username</label>
        <input type="text" name="username" required placeholder="Choose a username">
      </div>

      <!-- Email -->
      <div>
        <label>Email Address</label>
        <input type="email" name="email" required placeholder="name@example.com">
      </div>

      <!-- First & Last Name (Side by Side) -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
          <div>
            <label>First Name</label>
            <input type="text" name="firstname" required placeholder="Juan">
          </div>
          <div>
            <label>Last Name</label>
            <input type="text" name="lastname" required placeholder="Dela Cruz">
          </div>
      </div>

      <!-- Password -->
      <div>
        <label>Password</label>
        <input type="password" name="password" required placeholder="Min. 4 characters">
      </div>
      
      <button class="btn btn-primary" type="submit" style="width: 100%; margin-top: 10px;">Sign Up</button>
    </form>
    
    <p style="margin-top: 20px; text-align: center;">Already have an account? <a href="login.php" style="color: #0ea5a4; font-weight: bold;">Login here</a>.</p>
    <?php endif; ?>
  </section>
</main>
<?php include 'includes/footer.php'; ?>