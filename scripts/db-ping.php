<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqli = mysqli_init();
$mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
$mysqli->real_connect('127.0.0.1', 'root', '', 'tour_and_travels', 3306);
echo 'mysql: ok ' . $mysqli->server_info . PHP_EOL;
$mysqli->close();