<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const HOST = 'localhost'; //Server's IP or localhost
const USER = 'root'; //DB User ex root
const PWD = '';
const DBNAME = 'visitor_loggin_db';

function connect()
{
    $conn = new mysqli(HOST, USER, PWD, DBNAME);
    if ($conn->connect_error) {
        die('Error connecting to DB: ' . $conn->connect_error);
    }
    return $conn;
}
