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
<h2>Register</h2>
<input name="name" placeholder="Name" required>
<input name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="reg">Register</button>
</form>

<?php
if(isset($_POST['reg'])){
 $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
 $conn->query("INSERT INTO users(name,email,password) VALUES('{$_POST['name']}','{$_POST['email']}','$pass')");
 echo "<p style='text-align:center'>Registration successful</p>";
}
?>
</body>
</html>