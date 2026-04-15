<?php require 'config.php'; include 'header.php';
echo "<h3>Truck‑Drive Services</h3>";
foreach($pdo->query("SELECT * FROM services ORDER BY location") as $s){
    echo "{$s['name']} — {$s['location']} — {$s['contact']}<br>";
}
include 'footer.php'; ?>
