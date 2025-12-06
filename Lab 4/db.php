<?php 
    $mysqli = new mysqli("localhost", "root", "", "registration");

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }
?>