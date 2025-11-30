<?php
// this function require a connection object from `new mysqli`
function deleteLog(
    $conn = null,
    // callbacks
    $err_cb = null,
    $succ_cb = null,

    // INPUTS
    $id = null
) {
    $query = "DELETE FROM visitors WHERE `visitors`.`id` = $id";

    $result = $conn->query($query);

    if (!$result) {
        if ($err_cb) $err_cb($conn->error);
        $conn->close();
        return false;
    }

    if ($succ_cb) $succ_cb();
    $conn->close();
    return true;
}
