<?php
require 'includes/db.php';
session_start();
$notice = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo){
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  if($username === '' || $password === '') $notice = 'Enter username and password';
  else {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($password, $user['password_hash'])){
      $_SESSION['user'] = $user['username'];
      header('Location: index.php'); exit;
    } else {
      $notice = 'Invalid credentials';
    }
  }
}
include 'includes/header.php';
?>
<main class="main container">
  <section class="content">
    <h1>Login</h1>
    <?php if($notice) echo '<p class="notice">'.htmlspecialchars($notice).'</p>'; ?>
    <form method="post">
      <label>Username</label><br>
      <input type="text" name="username" required><br>
      <label>Password</label><br>
      <input type="password" name="password" required><br>
      <button class="btn btn-primary" type="submit">Login</button>
    </form>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
