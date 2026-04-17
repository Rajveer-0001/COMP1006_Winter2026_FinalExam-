<?php
//Start the session so we can access and destroy it
session_start();
 
//Destroy all session data — this logs the user out
session_destroy();
 
//Redirect to login page after logout
header("Location: login.php");
exit();
?>
