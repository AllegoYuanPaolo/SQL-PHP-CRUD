<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>logout</title>
    <style>
        fieldset {
            display: flex;
            align-items: center;
            justify-content: center;  
        }

        .inputField {
            display: flex;
            align-items: center;
            justify-content: center;
        }

    </style>
</head>
<body>
   <fieldset>
        <form method="post">
            <p>Are you sure you want to log-out?</p>
            
            <label>
            <input type="radio" name="answer" value="yes">Yes
            </label>

            <label>
                <input type="radio" name="answer" value="no">No
            </label>
            <br>
            <input type="submit" value="Confirm">
        </form>
    </fieldset>
    <?php


    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $answer = $_POST['answer'];
        if (isset($answer)){
                if ($answer === 'yes'){

                    
                    session_start();
                    
                    $_SESSION = array();
                    
                    session_destroy();
                    
                    header("Location: index.php");
                    exit;
                } else if ($answer === 'no'){
                    header("Location: dashboard.php");
                    exit;
                } else {
                    echo "<h1>Invalid Answer</h1>";
                }
            }
    }
    ?>



</body>
</html>