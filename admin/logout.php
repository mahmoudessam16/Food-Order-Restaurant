<?php 
    include("../config/constants.php");
    // Destry the session
    session_destroy(); // unsets $_SESSION['user']
    // redirect to login page
    header("location:".SITE_URL."admin/login.php");
?>