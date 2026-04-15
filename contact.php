<?php require 'config.php'; include 'header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $pdo->prepare("INSERT INTO contacts(name,email,message) VALUES(?,?,?)")
        ->execute([$_POST['name'],$_POST['email'],$_POST['message']]);
    /*  Optionally send email using PHPMailer */
    echo "Thanks, your message was sent!";
    header("Location: dashboard.php");
}

?>
<form method="post">
  Name:<input name="name" required><br>
  Email:<input type="email" name="email" required><br>
  Message:<textarea name="message" required></textarea><br>
  <button>Send</button>
</form>
<?php include 'footer.php'; ?>
