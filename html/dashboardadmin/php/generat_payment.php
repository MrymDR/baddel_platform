<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// generate_payment.php
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://developers.flouci.com/api/generate_payment',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
    "app_token": "62d84fe8-78ca-466d-a50f-1e4c6736659a",
    "app_secret": "a187b3dc-985a-4e43-a326-4290440af5cf",
    "accept_card": "true",
    "amount": "5000",
    "success_link": "https://specials-liability-attempts-ext.trycloudflare.com/dash/success.php",
    "fail_link": "https://specials-liability-attempts-ext.trycloudflare.com/dash/success.php"",
    "session_timeout_secs": 1200,
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;
/*if (isset($responseData['payment_url'])) {
    header('Location: ' . $responseData['payment_url']);
    exit();
} else {
    echo "Erreur lors de la génération du paiement.";
}*/
?>