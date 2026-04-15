
<?php
/*  owner/view_properties.php  */

require '../config.php';
include '../header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'owner') {
    exit('Forbidden – owners only');
}

/* delete handler */
if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM properties WHERE property_id = ? AND owner_id = ?")
        ->execute([$_GET['del'], $_SESSION['user_id']]);
    echo "<p style='color:green'>Property deleted.</p>";
}

/* fetch owner’s listings */
$sql = "SELECT p.*, (SELECT path FROM images WHERE property_id = p.property_id LIMIT 1) AS img
        FROM properties p
        WHERE owner_id = ?
        ORDER BY created_at DESC";
$stmt  = $pdo->prepare($sql);
$stmt->execute([ $_SESSION['user_id'] ]);
$props = $stmt->fetchAll();
?>

<h2>Your properties</h2>
<p><a href="add_property.php">+ Add new property</a></p>

<table border="1" cellpadding="6" cellspacing="0">
  <tr>
    <th>ID</th><th>Preview</th><th>Title</th><th>Type</th>
    <th>Location</th><th>Price</th><th>Posted</th><th>Actions</th>
  </tr>
<?php if (!$props): ?>
  <tr><td colspan="8">You haven’t posted anything yet.</td></tr>
<?php else: foreach ($props as $p): ?>
  <tr>
    <td><?= $p['property_id'] ?></td>
    <td>
      <?php if ($p['img']): ?>
        <img src="../owner/<?= htmlspecialchars($p['img']) ?>" width="80">
      <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($p['title']) ?></td>
    <td><?= $p['type'] ?></td>
    <td><?= htmlspecialchars($p['location']) ?></td>
    <td><?= $p['price'] ?></td>
    <td><?= substr($p['created_at'],0,10) ?></td>
    <td>
      <!-- Edit link removed as requested -->
      <a href="?del=<?= $p['property_id'] ?>"
         onclick="return confirm('Delete this property?')">Delete</a> |
      <a href="view_bookings.php?prop=<?= $p['property_id'] ?>">Bookings</a>
    </td>
  </tr>
<?php endforeach; endif; ?>
</table>

<?php include '../footer.php'; ?>
