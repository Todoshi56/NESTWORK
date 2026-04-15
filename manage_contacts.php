<?php

require 'config.php'; 
include 'header.php';        

/* --- 1. Authorisation check  */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit('Forbidden – admins only');
}

/* --- 2. Handle deletion ------------------------------------- */
if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM contacts WHERE contact_id = ?")
        ->execute([ $_GET['del'] ]);
    echo "<p style='color:green'>Message deleted.</p>";
}

/* --- 3. Fetch all contact messages -------------------------- */
$rows = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")
            ->fetchAll();
?>

<h2>Contact Us – Messages</h2>

<?php if (!$rows): ?>
    <p>No messages have been submitted yet.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Message</th>
            <th>Date</th><th>Action</th>
        </tr>
        <?php foreach ($rows as $c): ?>
            <tr>
                <td><?= $c['contact_id']; ?></td>
                <td><?= htmlspecialchars($c['name']); ?></td>
                <td><?= htmlspecialchars($c['email']); ?></td>
                <td><?= nl2br(htmlspecialchars($c['message'])); ?></td>
                <td><?= substr($c['created_at'], 0, 19); ?></td>
                <td>
                    <a href="?del=<?= $c['contact_id']; ?>"
                       onclick="return confirm('Delete this message?');">
                       Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php include 'footer.php'; ?>

