<?php
// this function require a connection object from `new mysqli`
function getAllLog($conn = null, $err_cb = null, $succ_cb = null)
{

    $query = "SELECT * FROM visitors ORDER BY date_of_visit DESC";

    $result = $conn->query($query);

    if (!$result) {
        if ($err_cb) $err_cb($conn->error);
        return;
    }

    $logs = [];
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }

    if ($succ_cb) $succ_cb();
    $conn->close();
    return $logs;
}
