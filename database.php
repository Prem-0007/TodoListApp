<?php

$server = "sql108.ezyro.com";

$user   = "ezyro_40613223";

$pass   = "7b8dce66e2aac03a";

$dbname = "ezyro_40613223_tododb";

$port   = 3306;

$conn = mysqli_connect($server, $user, $pass, $dbname, $port);

if (!$conn) {

    die("Connection Failed: " . mysqli_connect_error());
}
