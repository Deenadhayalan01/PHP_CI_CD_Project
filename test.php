<?php

require_once 'functions.php';

if (addMarks(40, 50) !== 90) {
    echo "Addition test failed\n";
    exit(1);
}

if (checkResult(50) !== "Pass") {
    echo "Pass test failed\n";
    exit(1);
}

if (checkResult(20) !== "Fail") {
    echo "Fail test failed\n";
    exit(1);
}

echo "All tests passed successfully!\n";

exit(0);