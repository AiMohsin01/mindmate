<?php
  session_start();
  include("php/config.php");
  if(!isset($_SESSION['valid'])){
   header("Location: index.php");
   exit();
  }

require 'vendor/autoload.php';

use Google\Cloud\Dialogflow\V2\SessionsClient;
use Google\Cloud\Dialogflow\V2\TextInput;
use Google\Cloud\Dialogflow\V2\QueryInput;

function detectIntent($projectId, $text, $sessionId = '12345') {
    $credentialsPath = __DIR__ . '/config/mindmate-454108-f074e5cd8857.json';
    putenv("GOOGLE_APPLICATION_CREDENTIALS=$credentialsPath");

    $sessionsClient = new SessionsClient();
    $session = $sessionsClient->sessionName($projectId, $sessionId);

    $textInput = (new TextInput())->setText($text)->setLanguageCode('en');
    $queryInput = (new QueryInput())->setText($textInput);

    $response = $sessionsClient->detectIntent($session, $queryInput);
    $queryResult = $response->getQueryResult();
    $reply = $queryResult->getFulfillmentText();

    $sessionsClient->close();
    return $reply;
}

// Example usage
$projectId = 'mindmate-454108';
$message = 'Hello, how are you?';
echo detectIntent($projectId, $message);
?>
