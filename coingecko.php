<?php
function getCoinGeckoPrice($coin) {
    $url = "https://api.coingecko.com/api/v3/simple/price?ids=$coin&vs_currencies=usd";
    $data = json_decode(file_get_contents($url), true);
    return $data[$coin]['usd'] ?? 0;
}
?>