<?php
// this function require a connection object from `new mysqli`
function updateLog(
    $conn = null,
    // callbacks
    $err_cb = null,
    $succ_cb = null,

    // INPUTS
    $id = null,
    $last_name = '',
    $first_name = '',
    $initial = '',
    $purpose = '',
    $contact = '',
    $office = '',
    $address = ''
) {

    $query = "UPDATE visitors
              SET 
                last_name = '$last_name', 
                first_name = '$first_name', 
                initial = '$initial', 
                purpose = '$purpose', 
                contact = '$contact', 
                office = '$office', 
                address = '$address'
              WHERE id = $id";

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
