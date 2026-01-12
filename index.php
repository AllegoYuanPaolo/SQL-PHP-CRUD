<?php
// Database connections vars
$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'testdb';

//Create connection
$conn = new mysqli ($host, $user, $pass, $database);

//Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//Try a query
$result = $conn->query('SELECT * FROM cars');

//Display results

echo "<h1>Car List</h1>";
if ($result->num_rows === 0){
    echo "No results found.";
}

while ($row = $result->fetch_assoc()) { 
    echo "Car ID: {$row['id']} - Brand: {$row['brand']} Model: {$row['model']}<br>";
    }
    
echo "<hr>";

//close the connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars</title>
</head>
<body>
   <form method="get" action="addEntry.html">
    <input type="submit" value="Add a New Car">
   </form>
</body>
</html>