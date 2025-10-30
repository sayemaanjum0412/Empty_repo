<?php

//
require_once "chatbot/Chatbot.php";
require_once "chatbot/Config.php";
require_once "chatbot/Database/Connection.php";
// initialize config
$config = new Config();
define("LOG", $config->log);
header(LOG ? "Content-Type: text/plain; charset=utf-8" : "Content-Type: application/json; charset=utf-8");
error_reporting(LOG ? E_ALL : JSON_ERROR_NONE);


$result = array(
    'status' => 'error',
    'type' => 'empty',
    'message' => 'empty message ...',
    'data' => 'empty',
);


// check request type
if (!isset($_REQUEST['requestType']) || !isset($_REQUEST['userInput'])) {
    $result['status'] = 'error';
    $result['type'] = htmlspecialchars($_REQUEST['requestType'], ENT_QUOTES, 'UTF-8');
    $result['message'] = 'requestType and userInput is required ...';
    $result['data'] = 'empty';
} else {


    // 若用户上传了userId则用uid当做用户唯一标识否则用ip
    $userId = isset($_REQUEST['userId']) ? htmlspecialchars($_REQUEST['userId'], ENT_QUOTES, 'UTF-8') : $_SERVER['REMOTE_ADDR'];
    LOG && print "userId : " . htmlspecialchars($userId, ENT_QUOTES, 'UTF-8') . "\n";

    // initialize chatbot
    $chatbot = new Chatbot($config, $userId);


    // talk
    if ($_REQUEST['requestType'] == 'talk') {
        //
        $userInput = htmlspecialchars($_REQUEST['userInput'], ENT_QUOTES, 'UTF-8');
        $chatbotReply = $chatbot->talk($userInput);
        //
        $data = $chatbot->getData();
        $result['status'] = 'success';
        $result['type'] = 'talk';
        $result['message'] = htmlspecialchars(trim(preg_replace("/\s+/", " ", $chatbotReply)), ENT_QUOTES, 'UTF-8');
        $result['data'] = $data;
    } elseif ($_REQUEST['requestType'] == 'forget') {
        $chatbot->forget();
        $result['status'] = 'success';
        $result['type'] = 'forget';
        $result['message'] = 'forgetting completed ...';
        $result['data'] = 'empty';
    } else {
        $result['status'] = 'error';
        $result['type'] = htmlspecialchars($_REQUEST['requestType'], ENT_QUOTES, 'UTF-8');
        $result['message'] = 'invalid request type ...';
        $result['data'] = 'empty';
    }

// {fact rule=cross-site-scripting@v1.0 defects=0}

}

if (LOG) {
    print "\n";
    print_r($result);
    print "\n";
} else {
    echo json_encode($result);
}

// {/fact}


