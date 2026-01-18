<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>

    <form method="POST">
        <label>Select Car to Update</label>
        <select name="car_ID">
            <?php
                session_start();
                $driver_id = $_SESSION['driver_id'];
                if (!isset($_SESSION['driver_id'])){
                    header("Location: index.php");
                    exit;
                }

                include 'databaseConn.php';
                $showCars = $conn->prepare('SELECT car_id, brand, model FROM cars WHERE driver_id = (?)');
                $showCars->bind_param("i", $driver_id);
                $showCars->bind_result($showCarID, $showBrand, $showModel);
                $showCars->execute();
                
                
                //Use the database as dropdown options
                while ($showCars->fetch()) {
                    echo "<option value= {$showCarID}> {$showBrand} {$showModel}</option>";
                }
                $showCars->close();
            ?>
        </select>
        <input type="submit" value="Update">
    </form>
            <?php 
                $selected = $_POST['car_ID'] ?? null;
                echo "{$selected}";
            ?>
    
    <?php
        $updateID = $_POST['car_ID'] ?? null;

        if ($updateID) {
            $stmt = $conn->prepare('SELECT car_id, brand, model FROM cars WHERE car_id = (?) and driver_id = (?)');
            $stmt->bind_param('ii', $updateID, $driver_id);
            $stmt->bind_result($id, $brand, $model);

            if ($stmt->execute()){
                while ($stmt->fetch()) {
                    echo "Updating Car ID: {$id} - {$brand} {$model}<br>";
                }

            }
        $stmt->close();
        }

    ?>

    <form method="POST">
        <input type="text" name="updateBrand">
        <input type="Submit" value="Update Brand">
    </form>

    <?php
                if(isset($_POST['updateBrand'])){
                    
                    $updateBrand = $_POST['updateBrand'];

                    $updateStmt = $conn->prepare('UPDATE cars SET brand = (?) WHERE car_id =(?)');
                    $updateStmt->bind_param('si', $updateBrand, $updateID);
                    echo "updateBrand {$updateBrand}, updateID {$updateID}";
                    
                    if ($updateStmt->execute()){
                        echo "<h2>Car Updated Successfully</h2>";
                    } else {
                        echo "Error updating car: {$updateStmt->error}";
                    }
                    $updateStmt->close();
                }
        
       
        $conn->close();
    
    ?>
    
    <!-- Back to Home button -->
    <form method="get" action="index.php">
        <input type="submit" value="Back to Home">
    </form>

</body>
</html>


