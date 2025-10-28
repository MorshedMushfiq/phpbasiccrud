<?php

// database connection

$host = 'localhost';
$username = 'root';
$password = '';
$database_name = 'studentcrud';

function connection() {
    global $host, $username, $password, $database_name;
    return $connnect = new mysqli( $host, $username, $password, $database_name );

}

