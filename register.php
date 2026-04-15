<?php require 'config.php'; include 'header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $hashed = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $pdo->prepare("INSERT INTO users(username,email,password,role)
                   VALUES(?,?,?,?)")
        ->execute([$_POST['username'], $_POST['email'], $hashed, $_POST['role']]);

    $id = $pdo->lastInsertId();
    if($_POST['role']=='owner'){
        $pdo->prepare("INSERT INTO owners(owner_id,phone,address) VALUES(?,?,?)")
            ->execute([$id, $_POST['phone'], $_POST['address']]);
    } elseif($_POST['role']=='admin'){
        $pdo->prepare("INSERT INTO admins(admin_id) VALUES(?)")->execute([$id]);
    }
    header("Location: index.php");
    exit;
}
?>
<form method="post">
  Username:<input name="username" required><br>
  Email:<input type="email" name="email" required><br>
  Password:<input type="password" name="password" required><br>
  Role:
    <select name="role">
        <option value="customer">Customer</option>
        <option value="owner">Owner</option>
        <option value="admin">Admin</option>
    </select><br>
  <div id="ownerExtra" style="display:none">
    Phone:<input name="phone"><br>
    Address:<textarea name="address"></textarea><br>
  </div>
  <button type="submit">Register</button>
</form>
<script>
document.querySelector('[name=role]').addEventListener('change',e=>{
  document.getElementById('ownerExtra').style.display = 
        e.target.value==='owner' ? 'block':'none';
});
</script>
<?php include 'footer.php'; ?>
