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
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if($username === '' || $password === '') {
        $notice = 'All fields are required.';
    } elseif(strlen($password) < 4) {
        $notice = 'Password must be at least 4 characters.';
    } else {
        // Check if username exists
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if($stmt->fetch()){
            $notice = 'Username is already taken.';
        } else {
            // Create user
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
            if($stmt->execute([$username, $hash])){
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
  <section class="content" style="max-width: 400px; margin: 50px auto; text-align: center;">
    <h1>Create Account</h1>
    <?php if($notice): ?>
        <p class="notice" style="<?= $success ? 'background:#dcfce7; color:#15803d;' : 'background:#fee2e2; color:#b91c1c;' ?>">
            <?= $notice ?>
        </p>
    <?php endif; ?>
    
    <?php if(!$success): ?>
    <form method="post" style="text-align: left;">
      <label>Username</label><br>
      <input type="text" name="username" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>
      
      <label>Password</label><br>
      <input type="password" name="password" required style="width: 100%; padding: 8px; margin-bottom: 20px;"><br>
      
      <button class="btn btn-primary" type="submit" style="width: 100%;">Sign Up</button>
    </form>
    <p style="margin-top: 15px;">Already have an account? <a href="login.php" style="color: #0ea5a4;">Login here</a>.</p>
    <?php endif; ?>
  </section>
</main>
<?php include 'includes/footer.php'; ?>