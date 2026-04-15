<?php
/*  owner/view_bookings.php  */

require '../config.php';        // starts session + connects $pdo
include '../header.php';

/* --- route‑guard: owners only ----------------------------------- */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'owner') {
    exit('Forbidden – owners only');
}

   if (isset($_GET['act'], $_GET['bid']) && ctype_digit($_GET['bid'])) {

    $map = ['confirm' => 'confirmed', 'cancel' => 'cancelled'];

    if (isset($map[$_GET['act']])) {
        $newStatus = $map[$_GET['act']];

        $upd = $pdo->prepare(
            "UPDATE bookings b
             JOIN   properties p ON p.property_id = b.property_id
             SET    b.status = :status
             WHERE  b.booking_id = :bid
               AND  p.owner_id  = :owner"
        );
        $upd->execute([
            ':status' => $newStatus,
            ':bid'    => $_GET['bid'],
            ':owner'  => $_SESSION['user_id']
        ]);
    }
}



/* -----------------------------------------------------------------
   2. Pull bookings that belong to *this* owner
      One JOIN grabs property details in the same round‑trip
   ----------------------------------------------------------------*/
$sql = "SELECT b.*, p.title, p.location
        FROM bookings  b
        JOIN properties p ON p.property_id = b.property_id
        WHERE p.owner_id = ?
        ORDER BY b.book_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([ $_SESSION['user_id'] ]);
$rows = $stmt->fetchAll();     // associative array
?>

<h2>Your bookings</h2>

<?php if (!$rows): ?>
    <p>No one has booked your properties yet.</p>
    <p><a href="view_properties.php">← back to your listings</a></p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th><th>Property</th><th>Location</th>
            <th>Customer</th><th>Email</th><th>Phone</th>
            <th>Booking Date</th><th>Status</th><th>Actions</th>
        </tr>
    <?php foreach ($rows as $b): ?>
        <tr>
            <td><?= $b['booking_id']; ?></td>
            <td><?= htmlspecialchars($b['title']); ?></td>
            <td><?= htmlspecialchars($b['location']); ?></td>
            <td><?= htmlspecialchars($b['customer']); ?></td>
            <td><?= htmlspecialchars($b['email']); ?></td>
            <td><?= htmlspecialchars($b['phone']); ?></td>
            <td><?= $b['book_date']; ?></td>
            <td><?= $b['status']; ?></td>
            <td>
                <?php if ($b['status'] === 'pending'): ?>
                    <a href="?act=confirm&bid=<?= $b['booking_id']; ?>">Confirm</a> |
                    <a href="?act=cancel&bid=<?= $b['booking_id']; ?>"
                       onclick="return confirm('Cancel this booking?');">Cancel</a>
                <?php else: ?>
                    —
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </table>
<?php endif; ?>
<button><a href="/owner/view_properties.php">← back to search</a></button>


<?php include '../footer.php'; ?>
