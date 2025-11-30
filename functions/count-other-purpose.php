<?php

function countOtherPurpose($logs = [])
{
    $count = 0;
    foreach ($logs as $log) {
        $purpose = trim(strtolower($log['purpose']));
        if ($purpose !== 'exam') {
            $count++;
        }
    }
    return $count;
}
