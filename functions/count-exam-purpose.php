<?php

function countExamPurpose($logs = [])
{
    $count = 0;

    foreach ($logs as $log) {
        if (strtolower(trim($log['purpose'])) === 'exam') {
            $count++;
        }
    }

    return $count;
}
