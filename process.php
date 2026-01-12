<?php
session_start();

require 'config.php';
require 'src/Validator.php';
require 'src/GeminiClient.php';

try {
    $code = $_POST['code'] ?? '';
    $language = $_POST['language'] ?? '';

    Validator::validate($code, $language);

    $client = new GeminiClient(GEMINI_API_KEY);
    $response = $client->analyze($language, $code);

    $_SESSION['ai_result'] = $response;
    $_SESSION['error'] = null;

    header("Location: result.php");
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    $_SESSION['ai_result'] = null;
    header("Location: index.php");
    exit;
}
