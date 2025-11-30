<?php

function filterLogs($logs = [], $filter = "")
{

    $today = date("Y-m-d");


    $logs = array_map(function ($log) {
        $log['purpose'] = trim($log['purpose']);
        return $log;
    }, $logs);


    $filtered = array_filter($logs, function ($v) use ($filter, $today) {
        $date = trim(substr($v['date_of_visit'], 0, 10));
        if ($filter === 'today') {
            return $date === $today;
        }
        if ($filter === '' || $filter === 'all') return true;
        return strtolower(trim($v['purpose'])) === strtolower($filter);
    });

    return $filtered;
}
