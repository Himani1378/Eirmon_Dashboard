<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'eirmon_crm_database';


$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}