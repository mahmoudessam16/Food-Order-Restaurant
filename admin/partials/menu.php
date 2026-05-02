<?php 
    include('../config/constants.php');
    include('login-check.php'); 
?>

<html>
    <head>
        <title>Food Order Website - Home Page</title>
        <link rel="stylesheet" href="../css/admin.css?v=<?php echo filemtime('../css/admin.css'); ?>">
    </head>

    <body>

<!-- Menu Section Starts -->
    <div class="menu">
        <div class="wrapper">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="manage-admin.php">Admin Manager</a></li>
                <li><a href="manage-categories.php">Category</a></li>
                <li><a href="manage-food.php">Food</a></li>
                <li><a href="manage-orders.php">Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
<!-- Menu Section Ends -->