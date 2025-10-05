<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if (!isset($_GET['type'])) {
    echo json_encode(["error" => "Missing type parameter"]);
    exit;
}

$type = $_GET['type'];
$headers = [
    "accept: application/json, text/plain, */*",
    "accept-encoding: gzip, deflate, br, zstd",
    "accept-language: en_IN",
    "appid: MYAADHAAR",
    "connection: keep-alive",
    "content-type: application/json",
    "host: tathya.uidai.gov.in",
    "origin: https://myaadhaar.uidai.gov.in",
    "referer: https://myaadhaar.uidai.gov.in/",
    "sec-ch-ua: \"Chromium\";v=\"140\", \"Not=A?Brand\";v=\"24\", \"Google Chrome\";v=\"140\"",
    "sec-ch-ua-mobile: ?0",
    "sec-ch-ua-platform: \"Windows\"",
    "user-agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36",
    "x-request-id: 2dee085d-ff32-400a-b1c8-fdfe20960e1b"
];

if ($type === "captcha") {
    // 🔹 Captcha API
    $url = "https://tathya.uidai.gov.in/audioCaptchaService/api/captcha/v3/generation";
    $payload = json_encode([
        "audioCaptchaRequired" => true,
        "captchaLength" => "6",
        "captchaType" => "2"
    ]);
} elseif ($type === "verify") {
    // 🔹 Aadhaar Verify API
    $input = json_decode(file_get_contents("php://input"), true);
    if (!$input) {
        echo json_encode(["error" => "Missing JSON body"]);
        exit;
    }

    $url = "https://tathya.uidai.gov.in/uidVerifyRetrieveService/api/verifyUID";
    $payload = json_encode([
        "captcha" => $input['captcha'],
        "captchaLogic" => "V3",
        "captchaTxnId" => $input['captchaTxnId'],
        "transactionId" => "2dee085d-ff32-400a-b1c8-fdfe20960e1b",
        "uid" => $input['uid']
    ]);
} else {
    echo json_encode(["error" => "Invalid type"]);
    exit;
}

// 🔹 CURL call to UIDAI via Proxy
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_TIMEOUT => 25
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo json_encode(["error" => "Proxy connection failed: $error"]);
} else {
    echo $response;
}
