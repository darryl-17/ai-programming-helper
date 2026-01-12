<?php

echo "=== AI Programming Helper - Local Test ===\n\n";


echo "1. PHP Version: " . PHP_VERSION . "\n";
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    echo "   ✅ PHP version is compatible\n\n";
} else {
    echo "   ⚠️  PHP 7.4+ recommended\n\n";
}


echo "2. Checking required files:\n";
$requiredFiles = [
    'config.php',
    'index.php',
    'process.php',
    'result.php',
    'src/GeminiClient.php',
    'src/Validator.php'
];

$allFilesExist = true;
foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo "   ✅ $file exists\n";
    } else {
        echo "   ❌ $file MISSING\n";
        $allFilesExist = false;
    }
}
echo "\n";


echo "3. Checking configuration:\n";
if (file_exists('config.php')) {
    require 'config.php';
    if (defined('GEMINI_API_KEY') && !empty(GEMINI_API_KEY) && GEMINI_API_KEY !== 'YOUR_API_KEY_HERE') {
        echo "   ✅ API key is set\n";
        echo "   Key: " . substr(GEMINI_API_KEY, 0, 20) . "...\n";
    } else {
        echo "   ⚠️  API key needs to be set in config.php\n";
    }
}
echo "\n";


echo "4. Checking classes:\n";
if (file_exists('src/Validator.php')) {
    require 'src/Validator.php';
    if (class_exists('Validator')) {
        echo "   ✅ Validator class loaded\n";
    }
}

if (file_exists('src/GeminiClient.php')) {
    require 'src/GeminiClient.php';
    if (class_exists('GeminiClient')) {
        echo "   ✅ GeminiClient class loaded\n";
    }
}
echo "\n";


echo "5. Testing Validator:\n";
try {
    Validator::validate("function test() { return true; }", "JavaScript");
    echo "   ✅ Validator accepts valid input\n";
} catch (Exception $e) {
    echo "   ❌ Validator error: " . $e->getMessage() . "\n";
}

try {
    Validator::validate("", "");
    echo "   ❌ Validator should reject empty input\n";
} catch (Exception $e) {
    echo "   ✅ Validator correctly rejects empty input\n";
}
echo "\n";


echo "6. Checking cURL extension:\n";
if (function_exists('curl_init')) {
    echo "   ✅ cURL is available\n";
} else {
    echo "   ❌ cURL is NOT available (required for API calls)\n";
}
echo "\n";


echo "7. Checking session support:\n";
if (function_exists('session_start')) {
    echo "   ✅ Sessions are supported\n";
} else {
    echo "   ❌ Sessions NOT supported\n";
}
echo "\n";


echo "=== Test Summary ===\n";
if ($allFilesExist) {
    echo "✅ All required files are present\n";
    echo "✅ Application structure is correct\n";
    echo "\nNext step: Get a Gemini API key and update config.php\n";
    echo "Then test at: http://localhost/ai-programming-helper\n";
} else {
    echo "❌ Some files are missing. Please check the file structure.\n";
}
