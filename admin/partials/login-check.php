<?php 
    if (!isset($_SESSION['user'])) { // if user session is not set, means user is not logged in

        $_SESSION['no-login-message'] = "<div class='error'>Please login to access Admin Panel.</div>";
        header("location:".SITE_URL."admin/login.php");
    }
?>