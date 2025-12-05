<?php
require 'includes/db.php';
session_start();

if(isset($_SESSION['user'])){
    header('Location: index.php');
    exit;
}

$notice = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if($username === '' || $password === '') {
        $notice = 'Please enter both username and password.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if($user && password_verify($password, $user['password_hash'])){
            
            $_SESSION['user'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            
            
            $_SESSION['role'] = $user['role']; 
            
            header('Location: index.php'); 
            exit;
        } else {
            $notice = 'Invalid username or password.';
        }
    }
}

include 'includes/header.php';
?>
<main class="main container">
  <section class="content" style="max-width: 400px; margin: 50px auto; text-align: center;">
    <h1>Login</h1>
    <?php if($notice): ?>
        <p class="notice" style="background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5;"><?= htmlspecialchars($notice) ?></p>
    <?php endif; ?>
    
    <form method="post" style="text-align: left;">
      <label>Username</label><br>
      <input type="text" name="username" required style="width: 100%; padding: 8px; margin-bottom: 10px;"><br>
      
      <label>Password</label><br>
      <input type="password" name="password" required style="width: 100%; padding: 8px; margin-bottom: 20px;"><br>
      
      <button class="btn btn-primary" type="submit" style="width: 100%;">Login</button>
    </form>
    
    <p style="margin-top: 15px;">Don't have an account? <a href="signup.php" style="color: #0ea5a4;">Sign up here</a>.</p>
  </section>
</main>
<?php include 'includes/footer.php'; ?>