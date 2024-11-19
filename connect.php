<?php
//Localhost
$mysqli = new mysqli("localhost", "root", "", "careguides");

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
}


//Website
//$mysqli = new mysqli("sql309.infinityfree.com", "if0_37575966", "mSoQDCs38DUXEZ", "if0_37575966_careguides");
//$mysqli->set_charset("utf8mb4");
//if ($mysqli->connect_errno) {
//    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
//}
?>

