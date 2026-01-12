<?php
$conn = new mysqli ('localhost', 'root', '', 'testdb');

if ($conn->connect_error) {
    die("Connection failed: {$conn->connect_error}");
}

$name = $_POST['brand'];
$model = $_POST['model'];

$sql = "INSERT INTO cars (brand, model) VALUES ('$name', '$model')";

if ($conn->query($sql) === TRUE){
    echo "New car Added successfully";
} else {
    echo "Error: {$conn->error}";
}

$conn->close();

?>