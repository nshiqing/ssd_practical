<?php

$search = trim($_POST["search"] ?? '');

// Length check
if (strlen($search) < 3 || strlen($search) > 30) {
    header("Location: index.php");
    exit();
}

// Allow only letters, numbers and spaces
if (!preg_match('/^[A-Za-z0-9 ]+$/', $search)) {
    header("Location: index.php");
    exit();
}

$patterns = [
    '/<script/i',
    '/javascript:/i',
    '/onerror/i',
    '/onload/i',
    '/union\s+select/i',
    '/drop\s+table/i',
    '/or\s+1=1/i',
    '/--/'
];

foreach ($patterns as $pattern) {
    if (preg_match($pattern, $search)) {
        header("Location: index.php");
        exit();
    }
}

require 'db.php';

$stmt = $pdo->prepare(
    "INSERT INTO `2403161` (search_query) VALUES (?)"
);

$stmt->execute([$search]);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
</head>

<body>

<h2>Search Result</h2>

<p>

You searched for:

<strong>

<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>

</strong>

</p>

<br>

<a href="index.php">

<button>

Back

</button>

</a>

</body>
</html>
