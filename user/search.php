<?php
/*  user/search.php  */

require '../config.php';   // starts session + connects $pdo
include '../header.php';   // shared nav

// 1. grab the search term
$q = trim($_GET['q'] ?? '');

// 2. prepare & execute the query
//    - filters by location, type or title
//    - excludes any property_id with a confirmed booking
$sql = "
  SELECT *
    FROM properties
   WHERE (location LIKE :q
       OR  type     LIKE :q
       OR  title    LIKE :q)
     AND property_id NOT IN (
         SELECT property_id
           FROM bookings
          WHERE status = 'confirmed'
     )
   ORDER BY created_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':q' => "%{$q}%"
]);
$results = $stmt->fetchAll();
?>

<h2>Search Properties</h2>

<form method="get">
  <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search by location/type/title">
  <button type="submit">Search</button>
</form>

<?php if (!$results): ?>
    <p>No properties found.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <th>Title</th><th>Type</th><th>Location</th><th>Price</th><th>View</th>
      </tr>
      <?php foreach ($results as $p): ?>
        <tr>
          <td><?= htmlspecialchars($p['title']) ?></td>
          <td><?= htmlspecialchars($p['type']) ?></td>
          <td><?= htmlspecialchars($p['location']) ?></td>
          <td><?= htmlspecialchars($p['price']) ?></td>
          <td>
            <a href="property.php?id=<?= $p['property_id'] ?>">View</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php include '../footer.php'; ?>

