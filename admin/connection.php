<?php
#################################################
# This file is used to configuration of database# 
# detail to use connectivity with database      #
#################################################

$baseurl = $_SERVER['SERVER_NAME'] ?? 'localhost';

if ($baseurl == 'localhost' || $baseurl == '127.0.0.1') {
    if (!defined("DB_HOSTNAME")) define("DB_HOSTNAME", "localhost");
    if (!defined("DB_USERNAME")) define("DB_USERNAME", "root");
    if (!defined("DB_PASSWORD")) define("DB_PASSWORD", "");
    if (!defined("DB_DATABASE")) define("DB_DATABASE", "oripole_bodb");
} else {
    if (!defined("DB_HOSTNAME")) define("DB_HOSTNAME", "localhost");
    if (!defined("DB_USERNAME")) define("DB_USERNAME", "oripole_bodb");
    if (!defined("DB_PASSWORD")) define("DB_PASSWORD", "vRuZABw3pLFbWU2FkBW2");
    if (!defined("DB_DATABASE")) define("DB_DATABASE", "oripole_bodb");
}

$con = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE) or die('MySQL connect failed. ' . mysqli_connect_error());
mysqli_set_charset($con, "utf8mb4");
$conn = $con;
?>