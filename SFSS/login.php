<?php
// load session
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head><title>Login</title></head>
<body>
    <!-- Self-Submitting Form to handle Logins -->
    <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
        <p>
            <label for="username">Username:</label>
            <input type="text" name="username" id="username">
        </p>
        <p>
            <input type="submit" value="Login">
        </p>
    </form>
</body>
</html>


<?php
// Handles Self-Submitting Form
if(isset($_POST['username'])){  
    // FILTER INPUT for proper username
    if( !preg_match('/^[\w_\-]+$/', $_POST['username']) ){
        echo "Invalid username";
        exit;
    }
    
    // Route to view.php when a valid username is entered
    $h = fopen("/srv/credentials/users.txt", "r");
    while( !feof($h) ){		     
		$name = fgets($h);
        $name = trim($name);
        if ($name == $_POST['username']){
            $_SESSION['username'] = $name;
            header("Location: view.php");
            fclose($h);
            exit;   // we call exit here so that the script will stop executing before the connection is broken
        }
    }
    fclose($h);

    // If not already rerouted, then the input username is invalid. say so. 
    printf('Invalid Username');
}
?>