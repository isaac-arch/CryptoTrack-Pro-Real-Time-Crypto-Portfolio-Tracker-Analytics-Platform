<?php include "../config/db.php"; if(!isset($_SESSION['user'])) header("Location: login.php"); ?>
<!DOCTYPE html>
<html>
<head>
<style>
body{background:#0f172a;color:#e5e7eb;font-family:Arial}
table{width:80%;margin:30px auto;border-collapse:collapse}
td,th{border-bottom:1px solid #1e293b;padding:10px}
.card{background:#020617;padding:20px;width:80%;margin:30px auto;border-radius:8px}
</style>
<script>
function loadPrice(coin,type,id){
 fetch("../api/prices.php?coin="+coin+"&type="+type)
 .then(r=>r.text())
 .then(p=>document.getElementById(id).innerText="$"+parseFloat(p).toFixed(2));
}
</script>
</head>
<body>

<div class="card">
<h2>Your Portfolio</h2>
<table>
<tr><th>Coin</th><th>Qty</th><th>Price</th></tr>

<?php
$res=$conn->query("SELECT * FROM portfolios WHERE user_id=".$_SESSION['user']['id']);
$i=0;
while($r=$res->fetch_assoc()){
 $i++;
 echo "<tr>
 <td>{$r['symbol']}</td>
 <td>{$r['quantity']}</td>
 <td id='p$i'>Loading...</td>
 <script>loadPrice('{$r['symbol']}','coingecko','p$i')</script>
 </tr>";
}
?>
</table>
</div>

</body>
</html>