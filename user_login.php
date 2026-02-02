<?php include "../config/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<style>
body{background:#0f172a;color:white;font-family:Arial}
form{width:400px;margin:100px auto;background:#020617;padding:30px;border-radius:8px}
input,button{width:100%;padding:10px;margin-top:10px}
button{background:#2563eb;color:white;border:none}
</style>
</head>
<body>
<form method="POST">
<h2>Login</h2>
<input name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
 $res=$conn->query("SELECT * FROM users WHERE email='{$_POST['email']}'");
 $u=$res->fetch_assoc();
 if(password_verify($_POST['password'],$u['password'])){
   $_SESSION['user']=$u;
   header("Location: dashboard.php");
 }
}
?>
</body>
</html>