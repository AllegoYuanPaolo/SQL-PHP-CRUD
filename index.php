<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Log in</h1>
    <hr>
    <form method="POST">
        <label>Username: </label>
        <input type="text" name="username" placeholder="Ex: John Doe" required>
        
        <br>
        <label>Password: </label>
        <input type="password" name="password" id="password"
        placeholder="Your Password" 
        required>
        
        <br>
        <button type="button" onclick="togglePassword()">Show/Hide Password</button>
        <script>
            function togglePassword() {
                const pwd = document.getElementById("password");
                pwd.type = (pwd.type === "password") ? "text" : "password";
            }
        </script>

        <br>
        <input type="submit" value="Log-in">

    </form>

    <fieldset>
        <legend>Don't have an account yet?</legend>
        <a href="registerUser.php">Register here</a>
    </fieldset>

    <?php 
        include 'databaseConn.php';
        require 'validate.php';
        
        //Check if form is set
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            $username = Validation\sanitizeData($username);
            $password = Validation\sanitizeData($password);
            

            $stmt = $conn->prepare('SELECT password, team, driver_id FROM users WHERE name = ?');
            $stmt->bind_param('s', $username);

            if ($stmt->execute()){
                $stmt->bind_result($storedPasswordHash, $storedTeam, $storedDriverID);
                
                if($stmt->fetch()){
                    if (password_verify($password, $storedPasswordHash)){
                        
                        session_start(); //start session to allow user tracking
                        $_SESSION['driver_id'] = $storedDriverID; //store driver ID in session variable
                        $_SESSION['username'] = $username;
                        
                        header("Location: dashboard.php"); //redirect to dashboard
                        echo "Log-in Successful. Welcome, {$username} from team: {$storedTeam}";
                        exit;
                    } else {
                        echo "Invalid username or password";
                    }
                }
            }

            $stmt->close();
        }
        
        $conn->close();
    ?>


</body>
</html>
