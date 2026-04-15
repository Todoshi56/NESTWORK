<?php
/*  user/property.php  */

require '../config.php';   // starts session + $pdo
include '../header.php';

/*  1. Validate incoming property ID  */
$propId = $_GET['id'] ?? null;
if (!$propId || !ctype_digit($propId)) {
    echo "Invalid property ID."; include '../footer.php'; exit;
}

/*  2. Fetch property details + owner name  */
$sql = "SELECT p.*, u.username AS owner_name
        FROM properties p
        JOIN users u ON u.user_id = p.owner_id
        WHERE p.property_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([ $propId ]);
$property = $stmt->fetch();

if (!$property) {
    echo "Property not found."; include '../footer.php'; exit;
}

/*  3. Handle booking submission  */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book = $pdo->prepare(
        "INSERT INTO bookings(property_id, customer, email, phone, book_date)
         VALUES (?,?,?,?,?)"
    );
    $book->execute([
        $propId,
        $_POST['customer'], $_POST['email'],
        $_POST['phone'] ?? null,
        $_POST['date']
    ]);
    //echo "<p style='color:green'>Request sent! The owner will contact you soon.</p>";
    header("Location: search.php");
      
}

/*  4. Fetch all images for gallery  */
$imgs = $pdo->prepare("SELECT path FROM images WHERE property_id = ?");
$imgs->execute([ $propId ]);
$pictures = $imgs->fetchAll();
?>

<h2><?= htmlspecialchars($property['title']); ?></h2>
<p><strong>Type:</strong> <?= $property['type']; ?></p>
<p><strong>Location:</strong> <?= htmlspecialchars($property['location']); ?></p>
<p><strong>Price:</strong> <?= $property['price']; ?></p>
<p><strong>Owner:</strong> <?= htmlspecialchars($property['owner_name']); ?></p>
<p><?= nl2br(htmlspecialchars($property['description'])); ?></p>

<?php if ($pictures): ?>
    <h3>Gallery</h3>
    <?php foreach ($pictures as $pic): ?>
        <img src="../owner/<?=htmlspecialchars($pic['path']); ?>" width="180" style="margin:4px">
    <?php endforeach; ?>
<?php endif; ?>

<hr>
<h3>Book this property</h3>
<form method="post">
  Your name: <input name="customer" required><br>
  Email: <input type="email" name="email" required><br>
  Phone (optional): <input name="phone"><br>
  Desired date: <input type="date" name="date" required><br>
  <button>Send request</button>
</form>

<p><a href="search.php">← back to search</a></p>

<?php include '../footer.php'; ?>

