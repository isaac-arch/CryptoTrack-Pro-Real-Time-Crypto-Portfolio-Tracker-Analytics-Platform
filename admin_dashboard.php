<?php include "../config/db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<style>
body{background:#020617;color:#e5e7eb;font-family:Arial}
.card{background:#0f172a;padding:30px;width:70%;margin:50px auto;border-radius:8px}
</style>
</head>
<body>
<div class="card">
<h2>Admin Dashboard</h2>
<p>Total Users:
<?php echo $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c']; ?>
</p>
<p>Total Assets Tracked:
<?php echo $conn->query("SELECT COUNT(*) c FROM portfolios")->fetch_assoc()['c']; ?>
</p>
</div>
</body>
</html>