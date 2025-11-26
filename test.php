<?php
require __DIR__ . '/../vendor/autoload.php';

$channelAccessToken = getenv('LINE_CHANNEL_ACCESS_TOKEN');
$channelSecret = getenv('LINE_CHANNEL_SECRET');

$httpClient = new \LINE\LINEBot\HTTPClient\CurlHTTPClient($channelAccessToken);
$bot = new \LINE\LINEBot($httpClient, ['channelSecret' => $channelSecret]);

$body = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_LINE_SIGNATURE'];

if (empty($signature)){
    http_response_code(400);
    exit("Signature not found");
}

try {
    $events = $bot->parseEventRequest($body, $signature);
} catch (Exception $e) {
    error_log("Parse error: " . $e->getMessage());
    exit;
}

foreach ($events as $event) {
    if ($event instanceof \LINE\LINEBot\Event\MessageEvent\TextMessage) {

        $replyToken = $event->getReplyToken();
        $userMessage = $event->getText();

        // -----------------------------
        // ตรวจสอบ Keyword "แบดบอด"
        // -----------------------------
        if (mb_stripos($userMessage, "แบดบอด") !== false) {
            $bot->replyText($replyToken, "เรียกฉันว่า ‘แบดบอด’ ใช่ไหม 😎");
        } else {
            // ไม่พบ keyword — จะไม่ตอบ หรือจะตอบอย่างอื่นก็ได้
            // ตัวอย่าง: ไม่ตอบเลย
            // (ถ้าต้องการให้เงียบ ให้ return อย่างเดียว)
            return;
        }
    }
}

echo "OK";