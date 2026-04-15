<?php require '../config.php'; include '../header.php';
if($_SESSION['role']!=='owner') exit('Forbidden');

if($_SERVER['REQUEST_METHOD']==='POST'){
    $pdo->prepare("INSERT INTO properties(owner_id,type,title,location,price,description)
                   VALUES(?,?,?,?,?,?)")
        ->execute([$_SESSION['user_id'], $_POST['type'], $_POST['title'],
                   $_POST['location'], $_POST['price'], $_POST['description']]);
    $propId=$pdo->lastInsertId();
    // handle image upload (store file then DB path)
    if(!empty($_FILES['img']['name'])){
        $path = 'uploads/'.basename($_FILES['img']['name']);
        move_uploaded_file($_FILES['img']['tmp_name'],$path);
        $pdo->prepare("INSERT INTO images(property_id,path) VALUES(?,?)")
            ->execute([$propId,$path]);
    }
    header("Location: view_properties.php");
}
?>
<form method="post" enctype="multipart/form-data">
Type:<select name="type"><option>home</option><option>office</option></select><br>
Title:<input name="title" required><br>
Location:<input name="location" required><br>
Price:<input name="price" required><br>
Description:<textarea name="description"></textarea><br>
Image:<input type="file" name="img"><br>
<button>Post</button>
</form>
<?php include '../footer.php'; ?>
