<?php
// this function require a connection object from `new mysqli`
function addLog(
    $conn = null,
    // callbacks
    $err_cb = null,
    $succ_cb = null,

    // INPUTS

    $last_name = '',
    $first_name = '',
    $initial = '',
    $purpose = '',
    $contact = '',
    $office = '',
    $address = ''
) {

    $query = "INSERT INTO visitors
              (last_name, first_name, initial, purpose, contact, office, address)
              VALUES 
              ('$last_name', '$first_name', '$initial', '$purpose', '$contact', '$office', '$address')";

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
