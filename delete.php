<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete</title>
</head>
<body>

    <form method="POST">
        <label>Select Car to delete</label>
        <select name="car_ID">
            <?php
                 session_start();
                
                if (!isset($_SESSION['driver_id'])) {
                    header("Location: index.php");
                    exit();
                }
                $driver_id = $_SESSION['driver_id'];

                include 'databaseConn.php';
                $stmt = $conn->prepare('SELECT car_id, brand, model FROM cars WHERE driver_id = ?');
                $stmt->bind_param("i", $driver_id);
                $stmt->bind_result($CarID, $brand, $model);
                $stmt->execute();

                //Use the database as dropdown options
                while ($stmt->fetch()) {
                    echo "<option value= {$CarID}> {$brand} {$model}</option>";
                }
            ?>
        </select>
       
        <br>
        <input type="submit" value="Delete Car">
            
            <?php 
                //$selected = $_POST['car_ID'] ?? null;
                //echo "{$selected}";
            ?>

    </form>
    
    <?php
       
        $deleteItem = $_POST['car_ID'] ?? null;

        if ($deleteItem) {
            $stmt = $conn->prepare('SELECT car_id, brand, model FROM cars WHERE car_id = ? AND driver_id = ?');
            $stmt->bind_param('ii', $deleteItem, $driver_id);

            if ($stmt->execute()){
                $stmt->bind_result($id, $brand, $model);
            
                while ($stmt->fetch()) {
                    echo "Deleting Car ID: {$id} - {$brand} {$model}<br>";
                }
            
                    $deleteStmt = $conn->prepare('DELETE FROM cars WHERE car_id = ? AND driver_id = ?');
                    $deleteStmt->bind_param('ii', $deleteItem, $driver_id);
                    
                    if ($deleteStmt->execute()){
                        echo "<h2>Car Deleted Successfully</h2>";
                    } else {
                        echo "Error deleting car: {$deleteStmt->error}";
                    }
                    $deleteStmt->close();
            }
            $stmt->close();
            $conn->close();
        }
    ?>
    
    <!-- Back to Home button -->
    <form method="get" action="dashboard.php">
        <input type="submit" value="Back to Home">
    </form>

</body>
</html>