<?php
require 'config.php';          // starts session + connects $pdo
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* fetch the account by e‑mail */
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([ $_POST['email'] ]);
    $user = $stmt->fetch();

    /* -------- successful‑login block (add email line) -------- */
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['email']   = $user['email'];   //  ← NEW
        header('Location: dashboard.php');
        exit;
    } else {
        echo "<p style='color:red'>Invalid credentials</p>";
    }
}
?>

<!-- simple login form -->
<form method="post">
  Email:    <input type="email" name="email"    required><br>
  Password: <input type="password" name="password" required><br>
  <button type="submit">Login</button>
</form>

<?php include 'footer.php'; ?>

