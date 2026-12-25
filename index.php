<?php

require_once 'functions.php';

$mark1 = 40;
$mark2 = 50;

$total = addMarks($mark1, $mark2);
$result = checkResult($total);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Portal</title>
</head>
<body>

    <h1>Welcome to Student Portal</h1>

    <h2>PHP CI/CD Project</h2>

    <p>First Mark: <?= $mark1 ?></p>

    <p>Second Mark: <?= $mark2 ?></p>

    <p>Total: <?= $total ?></p>

    <p>Result: <?= $result ?></p>

    <p>Deployed using GitHub Actions and Render</p>

</body>
</html>