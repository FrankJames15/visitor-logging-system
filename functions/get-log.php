<?php
// this function require a connection object from `new mysqli`
function getLog($conn = null, $err_cb = null, $succ_cb = null, $id = null)
{

    $query = "SELECT * FROM visitors WHERE id = $id";

    $result = $conn->query($query);

    if (!$result) {
        if ($err_cb) $err_cb($conn->error);
        return;
    }

    $log = $result->fetch_assoc();


    if ($succ_cb) $succ_cb($log);
    $conn->close();
    return $log;
}
