<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Car</title>
</head>
<body>
    <?php 
        session_start();
        //if no session variable for driver_id; return to login
        if (!isset($_SESSION['driver_id'])) {
            header("Location: login.php");
            exit();
        }
    ?>

    <h1>Add New Car for <?php echo "{$_SESSION['username']}" ?></h1>
    <hr>

    <!-- Form to add a new car -->
    <form method="post">
        <label>Brand: </label>
        <input type="text" name="brand" placeholder="EX: Toyota" required>
        <label>Model</label>
        <input type="text" name="model" placeholder="EX: Supra" required>
        <br>
        <input type="submit" value="Add Car">
    </form>

    <!-- Back to Home button -->
    <form method="get" action="dashboard.php">
        <input type="submit" value="Back to Home">
    </form>

</body>
</html>

<?php
    include 'databaseConn.php';
    require 'validate.php';
    

    //Check if form was sent
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['brand']) && isset($_POST['model'])) {
        $name = $_POST['brand'];
        $model = $_POST['model'];
        

        $name = Validation\sanitizeData($name);
        $model = Validation\sanitizeData($model);

        $driver_id = $_SESSION['driver_id'] ?? null;
        
        if(empty($name) || empty($model)){
            die("Brand and Model cannot be empty");
        }

        //Prepare and bind the SQL query
        $stmt = $conn->prepare("INSERT INTO cars (brand, model, driver_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $model, $driver_id);

        //Execute the query and check for success
        if ($stmt->execute() === TRUE){
            echo "<fieldset>";
            echo "<h1>{$name} {$model} Added successfully</h1>";
            echo "</fieldset>";
        } else {
            echo "Error: {$stmt->error}";
        }

        //Close connections
        $stmt->close();
        $conn->close();
    }
?>