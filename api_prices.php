<?php
include "coingecko.php";
include "binance.php";

$coin = $_GET['coin'];
$type = $_GET['type'];

if ($type === "coingecko") {
    echo getCoinGeckoPrice($coin);
} else {
    echo getBinancePrice(strtoupper($coin));
}
?>