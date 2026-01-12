<?php
session_start();

if (!isset($_SESSION['ai_result'])) {
    $_SESSION['error'] = "No analysis found. Please submit code for analysis first.";
    header("Location: index.php");
    exit;
}

$data = $_SESSION['ai_result'];


$output = "No response generated.";

if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
    $output = $data['candidates'][0]['content']['parts'][0]['text'];
} elseif (isset($data['error']['message'])) {
    $output = "AI ERROR: " . $data['error']['message'];
} elseif (isset($data['candidates']) && empty($data['candidates'])) {
    $output = "The AI model did not generate a response. Please try again.";
}


unset($_SESSION['ai_result']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Analysis Result</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h1>ANALYSIS RESULT</h1>

    <pre><?php echo htmlspecialchars($output); ?></pre>

    <a href="index.php" class="btn">ANALYZE ANOTHER CODE</a>
</div>

</body>
</html>
