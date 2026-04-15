<?php
/*  Always start the session in config.php **before** you include this */
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Nestwork</title></head>
<body>

<nav>

<?php if (isset($_SESSION['role'])): ?>
    <a href="/dashboard.php">Dashboard</a> |
    <a href="/logout.php">Logout</a>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="/manage_contacts.php">Contact Msgs</a>
    <?php endif; ?> 
<?php else: ?>
    <a href="/index.php">Login</a> |
    <a href="/register.php">Register</a>
<?php endif; ?>
| <a href="/services.php">Services</a>
| <a href="/contact.php">Contact&nbsp;Us</a>
</nav>
<hr>
