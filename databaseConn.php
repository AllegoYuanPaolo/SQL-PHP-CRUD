<?php
$conn = new mysqli ('localhost', 'root', '', 'testdb');

if ($conn->connect_error){
    die("Connection failed: {$conn->connect_error}");
}

//Don't close the connection so it can be used else where
//Only close it in the file that it will be included in

?>