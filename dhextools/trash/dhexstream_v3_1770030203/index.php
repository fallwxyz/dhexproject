<?php
$url = "https://kuronime.moe/";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0");
$html = curl_exec($ch);
curl_close($ch);

libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadHTML($html);
$xpath = new DOMXPath($dom);

$data = [];
$items = $xpath->query("//div[contains(@class,'anime-card') or contains(@class,'col-sm')]"); // sesuaikan jika beda

foreach ($items as $item) {
    $title = $xpath->query(".//h3", $item)->item(0)->textContent ?? null;
    $link = $xpath->query(".//a", $item)->item(0)->getAttribute("href") ?? null;
    $views = $xpath->query(".//span[contains(text(),'Views')]", $item)->item(0)->textContent ?? null;
    
    $data[] = [
        "title" => trim($title),
        "link" => $link,
        "views" => trim($views),
    ];
}

echo json_encode($data, JSON_PRETTY_PRINT);
