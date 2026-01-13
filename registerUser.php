<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
</head>
<body>
    <!-- Form to register --> 
    <form method="POST">
        <h1>Register User</h1>
        
        <hr>
        
        <label>Username: </label>
        <input type="text" name="username" placeholder="Ex: john_doe" required>

        <br>
        <label>Team: </label>
        <input type="text" name="team" placeholder="Ex: Akina Speed Stars" required>
        
        <br>
        
        <label>Password: </label>
        <input type="password" name="password" id="password" placeholder="Your Password" required>
        
        <br>
        
        <button type="button" onclick="togglePassword()">Show/Hide Password</button>
        <script>
            function togglePassword() {
                const pwd = document.getElementById("password");
                pwd.type = (pwd.type === "password") ? "text" : "password";
            }
        </script>

        <br>
        <input type="submit" value="Register">
    </form>

    <?php 
        include 'databaseConn.php';
        require 'validate.php';
        
        //check if form was sent
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $team = $_POST['team'];
            $password = $_POST['password'];

            if (empty($username)) {
                echo "User name cannot be empty";
                die("Refresh the page to try again.");
            }

            if (empty($password)) {
                echo "Password cannot be empty";
                die("Refresh the page to try again.");
            }

            if (empty($team)) {
                echo "Team cannot be empty";
                die("Refresh the page to try again.");
            }

            
            $username = Validation\sanitizeData($username);
            $team = Validation\sanitizeData($team);
            
            $password = Validation\sanitizeData($password);
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare('INSERT INTO users (name, team, password) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $username, $team, $passwordHash);

            if ($stmt->execute() === TRUE){
                echo "<h2>User {$username} from {$team} registered successfully.</h2>";
            } else {
                echo "Error registering user: {$stmt->error}";
            }
            
            $stmt->close();
        }

        $conn->close();
    ?>


</body>
</html>