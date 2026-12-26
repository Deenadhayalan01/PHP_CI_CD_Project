<?php

function addMarks($a, $b)
{
    return $a - $b;
}

function checkResult($mark)
{
    if ($mark >= 35) {
        return "Pass";
    }

    return "Fail";
}