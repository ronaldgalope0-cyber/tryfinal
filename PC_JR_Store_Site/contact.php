<?php
require 'includes/db.php';
session_start();

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
            $sent = true;
        } catch (PDOException $e) {
            $error = "Sorry, we couldn't send your message. Please try again later.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

include 'includes/header.php';
?>
<main class="main container">
  
  <section class="content" style="max-width: 600px; margin: 40px auto;">
    
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Get in Touch</h1>
        <p class="lead" style="color: var(--text-muted); font-size: 1.1rem;">
            Have a question about a build? Need support? We'd love to hear from you.
        </p>
    </div>

    <!-- Success Message Card -->
    <?php if($sent): ?>
        <div class="notice" style="background: #dcfce7; color: #14532d; padding: 25px; border-radius: 12px; border: 1px solid #bbf7d0; text-align: center; flex-direction: column;">
            <div style="font-size: 3rem; margin-bottom: 10px;">🎉</div>
            <h3 style="margin-bottom: 10px;">Message Sent!</h3>
            <p>Thanks <strong><?= htmlspecialchars($name) ?></strong>! We'll reply to <u><?= htmlspecialchars($email) ?></u> shortly.</p>
            <a href="index.php" class="btn btn-primary" style="margin-top: 20px;">Back to Home</a>
        </div>
    
    <!-- Error Message -->
    <?php elseif($error): ?>
        <div class="notice" style="background: #fee2e2; color: #7f1d1d; border: 1px solid #fca5a5;">
            ⚠️ <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Contact Form Card -->
    <?php if(!$sent): ?>
    <div class="card" style="box-shadow: var(--shadow-md);">
        <form method="post" class="contact-form">
        
        <div>
            <label>Your Name</label>
            <input type="text" name="name" placeholder="e.g. Juan dela Cruz" required>
        </div>

        <div>
            <label>Email Address</label>
            <input type="email" name="email" placeholder="juan@example.com" required>
        </div>

        <div>
            <label>How can we help?</label>
            <textarea name="message" rows="5" placeholder="Tell us what you need..." required></textarea>
        </div>

        <button class="btn btn-primary" type="submit" style="width: 100%;">
            Send Message
        </button>
        </form>
    </div>
    
    <div style="text-align: center; margin-top: 30px; color: var(--text-muted); font-size: 0.9rem;">
        <p>Or email us directly at <a href="mailto:support@pcjrstore.com" style="color: var(--primary); text-decoration: underline;">support@pcjrstore.com</a></p>
    </div>
    <?php endif; ?>

  </section>
</main>
<?php include 'includes/footer.php'; ?>