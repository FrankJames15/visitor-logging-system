<?php

function countTodayLogs($logs = [])
{
    $today = date("Y-m-d");

    $count = 0;
    foreach ($logs as $log) {
        $date = trim(substr($log['date_of_visit'], 0, 10));
        if ($date === $today) {
            $count++;
        }
    }

    return $count;
}
