<?php
// live-kauf-webhook.php
$payload = file_get_contents("php://input");
$data = json_decode($payload, true);

// Optional: Sicherheitscheck, z. B. IP, Secret etc.

if ($data && isset($data["order_id"], $data["product_name"])) {
    $time = date("Y-m-d H:i:s");
    $product = htmlspecialchars($data["product_name"], ENT_QUOTES, 'UTF-8');
    $line = "[$time] Neues Kauf: $product\n";
    file_put_contents("live_kauf.txt", $line, FILE_APPEND | LOCK_EX);
}

http_response_code(200);
echo "OK";
?>
