<?php require '../config.php'; include '../header.php';
if($_SESSION['role']!=='admin') exit('Forbidden');

if(isset($_GET['del'])){
    $pdo->prepare("DELETE FROM users WHERE user_id=?")->execute([$_GET['del']]);
}
$users = $pdo->query("SELECT user_id,username,email,role FROM users")->fetchAll();
echo "<h3>Users</h3><table border=1>";
foreach($users as $u){
  echo "<tr><td>{$u['username']}</td><td>{$u['email']}</td><td>{$u['role']}</td>
        <td><a href='?del={$u['user_id']}' onclick='return confirm(\"Delete?\")'>X</a></td></tr>";
}
echo "</table>";
include '../footer.php';
?>
