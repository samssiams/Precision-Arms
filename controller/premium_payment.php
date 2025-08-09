<?php
include '../config.php';
include 'database.php';

$data = json_decode(file_get_contents('php://input'), true);
$amount = $data['amount'];

// Get secret key from environment or config
$secretKey = getenv('PAYMONGO_SECRET_KEY') ?: 'YOUR_PAYMONGO_SECRET_KEY_HERE';

$headers = [
    'Content-Type: application/json',
    'Authorization: Basic ' . base64_encode($secretKey . ':')
];

// Prepare the payload
$payload = json_encode([
    'data' => [
        'attributes' => [
            'amount' => $amount,
            'redirect' => [
                'success' => 'http://localhost/PrecisionArms/payment-success.php',
                'failed' => 'http://localhost/PrecisionArms/payment-failed.php' 
            ],
            'type' => 'gcash',
            'currency' => 'PHP'
        ]
    ]
]);

$ch = curl_init('https://api.paymongo.com/v1/sources');

curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

$response = curl_exec($ch);
curl_close($ch);

$responseData = json_decode($response, true);

if (isset($responseData['errors'])) {
    echo json_encode(['error' => $responseData['errors']]);
} 
else {
    $checkoutUrl = $responseData['data']['attributes']['redirect']['checkout_url'];
    echo json_encode(['redirect' => ['url' => $checkoutUrl]]);
}
?>
