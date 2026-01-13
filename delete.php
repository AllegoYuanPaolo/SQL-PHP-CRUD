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
                include 'databaseConn.php';
                $result = $conn->query('SELECT * FROM cars');
                
                //Use the database as dropdown options
                while ($row = $result->fetch_assoc()) {
                    echo "<option value= {$row['id']}> {$row['brand']} {$row['model']}</option>";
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
            $stmt = $conn->prepare('SELECT * FROM cars WHERE id = ?');
            $stmt->bind_param('i', $deleteItem);

            if ($stmt->execute()){
                $stmt->bind_result($id, $brand, $model);
            
                while ($stmt->fetch()) {
                    echo "Deleting Car ID: {$id} - {$brand} {$model}<br>";
                }
            
                    $deleteStmt = $conn->prepare('DELETE FROM cars WHERE id = ?');
                    $deleteStmt->bind_param('i', $deleteItem);
                    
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