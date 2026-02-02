<?php
function getBinancePrice($symbol) {
    $url = "https://api.binance.com/api/v3/ticker/price?symbol=".$symbol."USDT";
    $data = json_decode(file_get_contents($url), true);
    return $data['price'] ?? 0;
}
?>