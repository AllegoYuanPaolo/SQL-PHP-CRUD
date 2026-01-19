<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard</title>
    </head>
    <body>
        <?php 
        include 'databaseConn.php';
        
        
        
        session_start();
        //if no session variable for driver_id; return to login
        if (!isset($_SESSION['driver_id'])) {
            header("Location: login.php");
            exit();
        }

        $username = $_SESSION['username'];
        $driver_id = $_SESSION['driver_id'];
        
        $cookieName = "visit_count_{$driver_id}";

        if (isset($_COOKIE[$cookieName])) {
            $count = $_COOKIE[$cookieName] + 1;
        } else {
            $count = 1;
        }
        
        setcookie($cookieName, $count, time() + (86400 * 30 ), "/");
        
        if (isset($_COOKIE[$cookieName])){
            echo "<p>You have visitd the site {$count} times</p>";
        } else {
            echo "<p>Welcome! This is your first visit</p>";
        }
        
        $stmt = $conn->prepare('SELECT team FROM users WHERE driver_id = ?');
        $stmt->bind_param('i', $driver_id);

        $stmt->bind_result($teamName);
        
        $stmt->execute();
        $stmt->fetch();

    
    ?>
    <h1><?php echo "Welcome, {$username}!"; ?> </h1>
    <input type="button" value="Log-out"onclick="location.href='logout.php'">
    <hr>
    <h2><?php echo "Team: {$teamName}</h2>"; ?> </h2>



    <?php 
        $stmt->close();
        $conn->close(); 
    ?>

    <form method="get">
        <input type="button" value="Add a New Car" onclick="location.href='addEntry.php'">
        <input type="button" value="Delete a Car" onclick="location.href='delete.php'">
        <input type="button" value="Edit a Car" onclick="location.href='update.php'">
   </form>

    <fieldset>
        <legend>Cars</legend>
        <?php 
            include 'databaseConn.php';
            
            


            $stmt = $conn->prepare('SELECT brand, model FROM cars WHERE 
            driver_id = ?');
            $stmt->bind_param('i', $driver_id);
            $stmt->bind_result($brand, $model);

            $stmt->execute();

            while ($stmt->fetch()) {
                echo "- {$brand} {$model}<br>";
            }


            $conn->close();
        ?>
    </fieldset>
    
</body>
</html>