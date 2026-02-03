<?php
require 'config.php';

$msg="";

if($_SERVER['REQUEST_METHOD']=="POST"){

  $u=$_POST['username'];
  $e=$_POST['email'];
  $p=$_POST['password'];

  $c=$pdo->prepare("SELECT * FROM users WHERE username=?");
  $c->execute([$u]);

  if($c->rowCount()>0){
    $msg="المستخدم موجود";
  }else{

    $s=$pdo->prepare("INSERT INTO users(username,email,password)
                      VALUES(?,?,?)");

    $s->execute([$u,$e,$p]);

    $msg="تم التسجيل بنجاح";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h2>إنشاء حساب</h2>

<form method="POST">

<input name="username" placeholder="اسم المستخدم">

<input name="email" placeholder="البريد">

<input name="password" placeholder="كلمة المرور">

<button>تسجيل</button>

</form>

<p><?=$msg?></p>

<a href="index.php">العودة لتسجيل الدخول</a>

</div>

</body>
</html>
