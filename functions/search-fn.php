<?php

function searchByName($logs = [], $name = '')
{

    // echo "Search function called with name: " . htmlspecialchars($name) . "<br>";
    $results = [];
    if (empty($name)) {
        return $logs;
    };
    foreach ($logs as $log) {
        if (stripos($log['first_name'], $name) !== false) {
            $results[] = $log;
        }
    }
    return $results;
}
