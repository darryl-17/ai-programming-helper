<?php
session_start();
$error = $_SESSION['error'] ?? null;
$_SESSION['error'] = null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Programming Helper</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h1>WELCOME TO THE AI PROGRAMMING HELPER design by Darryl Wassi</h1>

    <?php if ($error): ?>
        <div class="error-message">
            <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="process.php">
        <label>Programming Language</label>
        <select name="language" required>
            <option value="">-- Select Language --</option>
            <option value="PHP">PHP</option>
            <option value="Python">Python</option>
            <option value="JavaScript">JavaScript</option>
            <option value="C++">C++</option>
        </select>

        <label>Paste Your Source Code</label>
        <textarea name="code" rows="15" placeholder="Paste your code here..." required></textarea>

        <button type="submit">ANALYZE CODE</button>
    </form>
</div>

</body>
</html>
