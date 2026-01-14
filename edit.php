<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
    <?php
        require 'databaseConn.php';
        require 'validate.php';

        session_start();

        if (!$_SESSION['driver_id']){
            header('Location: index.php');
            exit;
        }

        $driver_id = $_SESSION['driver_id'];
        $stmt = $conn->prepare('SELECT car_id,brand, model FROM cars WHERE driver_id = (?)');
        $stmt->bind_param('i', $driver_id);
        $stmt->bind_result($car_id, $brand, $model);
    ?>

    <h1>Edit Car details</h1>
    <form method="POST">
        <label>Select Car to Edit: </label>
        <select name="car_id">
            
            <?php
                if ($stmt->execute()) {
                    while ($stmt->fetch()){

                        echo "<option value={$car_id}> {$brand} {$model}</option><br>";
                    }
                    $stmt->close();
                }
            ?>
        </select>
        <input type="submit" value="Edit Car">
    </form>

    <form method="POST">
        <label>Brand: </label>
        <?php 
           $driver_id = $_POST['car_id'];
           $stmt = $conn->prepare('SELECT brand FROM cars WHERE car_id = ?');
           $stmt->bind_param('i', $driver_id );
        ?>

        <br>
    </form>



</body>
</html>